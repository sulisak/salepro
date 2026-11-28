<?php
// --- PHP EMVCo Dynamic QR Generator Logic ---
require_once __DIR__ . '/../../../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$raw_static_string = "00020101021115312031041800520446mch19FF924FFF6038570016A00526628466257701082771041802030020314mch19FF924FFF65204549953034185802LA5921 KHAO PING SAMAIPHONE6002VT62200716stk6a7d38e1afe846304B15D";
$merchant_name     = "KHAO PING SAMAIPHONE";

$decimal_print  = isset($_SESSION['decimal_print']) && $_SESSION['decimal_print'] !== '' ? (int)$_SESSION['decimal_print'] : 0;
$base_url_clean = rtrim(isset($base_url) ? $base_url : '', '/');
?>

<style>
.video-container {
    position: relative;
    padding-bottom: 56.25%;
    padding-top: 30px;
    height: 0;
    overflow: hidden;
}

.btn-group-xs>.btn,
.btn-xs {
    padding: 4px 10px;
    font-size: 20px;
    line-height: 1.5;
    border-radius: 4px;
    min-width: 170px;
    height: 54px;
    font-family: 'Phetsarath OT', sans-serif;
}

.video-container iframe,
.video-container object,
.video-container embed {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.top-qr-dual-bar {
    margin-bottom: 14px;
    padding: 14px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 10px;
    font-size: 22px;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-main-heading {
    font-size: 28px;
    font-weight: bold;
    color: #d9534f;
    margin-bottom: 12px;
    text-align: center;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-dual-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    justify-content: center;
    align-items: stretch;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-left-card {
    flex: 1 1 280px;
    border: 2px solid #1e7e34;
    background: #e8f5e9;
    padding: 14px;
    border-radius: 10px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-right-card {
    flex: 1 1 280px;
    border: 2px solid #0056b3;
    background: #f0f7ff;
    padding: 14px;
    border-radius: 10px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-card-title-green {
    color: #ec0707;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 8px;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-card-title-blue {
    color: #0056b3;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 8px;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-amount-row {
    font-size: 26px;
    font-weight: bold;
    color: #222;
    margin-top: 8px;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-amount-val {
    font-weight: bold;
    color: #d9534f;
    font-size: 28px;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-static-note {
    font-size: 26px;
    color: #0056b3;
    margin-top: 8px;
    font-weight: bold;
    line-height: 1.35;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-placeholder-text {
    width: 185px;
    height: 185px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #666;
    font-family: 'Phetsarath OT', sans-serif;
}

.qr-img-frame {
    background: #fff;
    padding: 6px;
    display: inline-block;
    border-radius: 8px;
}

.receipt-panel {
    font-size: 22px;
    font-weight: bold;
    font-family: 'Phetsarath OT', sans-serif;
    height: 93vh;
    max-height: 93vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    margin-bottom: 0;
}

.receipt-panel .panel-body {
    flex: 1 1 auto;
    min-height: 0;
    height: 100%;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 10px 12px;
    font-family: 'Phetsarath OT', sans-serif;
}

.receipt-panel .receipt-header-table {
    flex: 0 0 auto;
    margin-bottom: 0;
    font-family: 'Phetsarath OT', sans-serif;
}

.receipt-panel #salebox {
    flex: 1 1 auto;
    min-height: 0;
    height: auto !important;
    overflow-y: auto;
    overflow-x: hidden;
    font-family: 'Phetsarath OT', sans-serif;
}

.receipt-panel .receipt-totals-table {
    flex: 0 0 auto;
    margin-top: auto;
    margin-bottom: 0;
    background-color: #fcf8e3;
    border: 2px solid #dc3545;
    font-family: 'Phetsarath OT', sans-serif;
}

.receipt-panel .receipt-totals-table td,
.receipt-panel .receipt-totals-table th {
    padding: 6px 8px !important;
    font-family: 'Phetsarath OT', sans-serif;
}

.summary-row-lg {
    font-size: 28px !important;
    font-weight: bold;
    font-family: 'Phetsarath OT', sans-serif;
}

.grand-total-label {
    font-size: 36px !important;
    font-family: 'Phetsarath OT', sans-serif;
}

.grand-total-amount {
    color: #000;
    font-size: 52px !important;
    line-height: 1.05 !important;
    font-weight: bold;
    border: 1px solid orange;
    font-family: 'Phetsarath OT', sans-serif;
}

.sub-discount-row {
    font-size: 18px !important;
    font-family: 'Phetsarath OT', sans-serif;
}
</style>

<font style="font-family:Phetsarath OT">

    <div id="money_change_showcus" class="container" ng-app="firstapp" ng-controller="Index"
        style="display:none;margin-left: 0px; padding-left: 0px; padding-right: 0px; margin-right: 0px;width: 100%;font-size:22px;font-family:'Phetsarath OT',sans-serif;">

        <div ng-if="money_change_showcus[0].money_change_showcus =='0.01' && listsale.length==0">
            <?php
            $url = isset($_SESSION['youtube_url_forcus']) ? $_SESSION['youtube_url_forcus'] : '';
            if ($url != '') {
                parse_str(parse_url($url, PHP_URL_QUERY), $my_array_of_vars);
            }
            ?>
        </div>

        <div class="col-md-8" style="font-size:24px;font-family: 'Phetsarath OT', sans-serif;">

            <!-- TOP DUAL QR SECTION: DYNAMIC QR ON LEFT | AUTO-SHOWN STATIC QR ON RIGHT -->
            <div class="top-qr-dual-bar">
                <div class="qr-main-heading">
                    📱 ສະແກນຈ່າຍເງິນ (Scan to Pay)
                </div>

                <div class="qr-dual-grid">

                    <!-- LEFT: BCEL DYNAMIC QR -->
                    <div class="qr-left-card">
                        <div class="qr-card-title-green">
                            BCEL QR ຕາມຍອດ (ໃນບິນ)
                        </div>
                        <div class="qr-img-frame" style="border: 1px solid #c8e6c9;">
                            <img ng-if="dynamicQrImage" id="dynamic-qr-img" ng-src="{{dynamicQrImage}}"
                                alt="BCEL Dynamic QR"
                                style="width: 185px; height: 185px; object-fit: contain; display: block; margin: 0 auto;">
                            <div ng-if="!dynamicQrImage" class="qr-placeholder-text">
                                ລໍຖ້າສ້າງ QR...
                            </div>
                        </div>
                        <div class="qr-amount-row">
                            ຍອດລວມ: <span id="qr-amount-text"
                                class="qr-amount-val">{{getNetTotal() | number:<?php echo $decimal_print; ?>}}</span>
                            ກີບ
                        </div>
                    </div>

                    <!-- RIGHT: AUTO-SHOWN STATIC QR -->
                    <div class="qr-right-card">
                        <div class="qr-card-title-blue">
                            QR (Static QR ບັນຊີຮ້ານ)
                        </div>
                        <div class="qr-img-frame" style="border: 1px solid #cce0ff;">
                            <img ng-if="staticQrImage" ng-src="{{getStaticQrSrc()}}" alt="Static QR"
                                style="width: 185px; height: 185px; object-fit: contain; display: block; margin: 0 auto;">
                            <div ng-if="!staticQrImage" class="qr-placeholder-text">
                                ລໍຖ້າຮູບ Static QR...
                            </div>
                        </div>
                        <div class="qr-static-note">
                            ໂອນຕາມຍອດເງິນຕາມໃຈ/ ບັນຊີຮ້ານຄ້າໂດຍກົງ
                        </div>
                    </div>

                </div>
            </div>

            <!-- MAIN BANNER / CAROUSEL / VIDEO / LAST PRODUCT -->
            <table width="100%" height="100%">
                <tr>
                    <td>
                        <?php if (isset($image1) && $image1 != '') { ?>
                        <div id="myCarousel" class="carousel slide" data-ride="carousel"
                            data-interval="<?php echo $changetime; ?>" style="display:none;">
                            <div class="carousel-inner">
                                <div class="item active">
                                    <img src="<?php echo $base_url; ?>/<?php echo $image1; ?>"
                                        style="width:100%;height:<?php echo $picheight; ?>px;">
                                </div>
                                <div ng-if="bannerlist[0].image2!=''" class="item">
                                    <img src="<?php echo $base_url; ?>/<?php echo $image2; ?>"
                                        style="width:100%;height:<?php echo $picheight; ?>px;">
                                </div>
                                <div ng-if="bannerlist[0].image3!=''" class="item">
                                    <img src="<?php echo $base_url; ?>/<?php echo $image3; ?>"
                                        style="width:100%;height:<?php echo $picheight; ?>px;">
                                </div>
                                <div ng-if="bannerlist[0].image4!=''" class="item">
                                    <img src="<?php echo $base_url; ?>/<?php echo $image4; ?>"
                                        style="width:100%;height:<?php echo $picheight; ?>px;">
                                </div>
                                <div ng-if="bannerlist[0].image5!=''" class="item">
                                    <img src="<?php echo $base_url; ?>/<?php echo $image5; ?>"
                                        style="width:100%;height:<?php echo $picheight; ?>px;">
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <div ng-if="bannerlist[0].image1==''" class="video-container">
                            <?php if (isset($my_array_of_vars['v']) && $my_array_of_vars['v'] != '') { ?>
                            <iframe width="100%" height="100%"
                                src="https://www.youtube.com/embed/<?php echo $my_array_of_vars['v']; ?>?autoplay=1&loop=1&playlist=<?php echo $my_array_of_vars['v']; ?>"
                                frameborder="0" allow="autoplay; encrypted-media"></iframe>
                            <?php } ?>

                            <?php if (!isset($my_array_of_vars['v'])) { ?>
                            <center>
                                <img ng-if="listsale.length > 0 && listsale[listsale.length-1].product_image != ''"
                                    ng-src="<?php echo $base_url; ?>/{{listsale[listsale.length-1].product_image}}"
                                    class="img img-responsive">
                            </center>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="panel panel-default col-md-4 receipt-panel">
            <div class="panel-body">

                <div ng-if="showcusnamescore && showcusnamescore.cus_name_show"
                    style="font-size:25px;margin-bottom:6px;flex:0 0 auto;">
                    <b>
                        <center>ຊື່ລູກຄ້າ: {{showcusnamescore.cus_name_show}} ມີ
                            {{showcusnamescore.customer_score_show | number}} point
                        </center>
                    </b>
                </div>

                <table class="table table-hover receipt-header-table" width="100%">
                    <thead
                        style="font-size:30px;background-color:#0099ff;color:#fff;text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;">
                        <tr>
                            <th width="<?php if ($show_pricepernum == '0') { echo '35%'; } else { echo '60%'; } ?>">
                                <?= $lang_productname ?></th>
                            <th width="20%" class="text-center"> QTY</th>
                            <?php if ($show_pricepernum == '0') { ?>
                            <th width="25%" class="text-right"> <?= $lang_price ?>/ໜ່ວຍ</th>
                            <?php } ?>
                            <th width="25%" class="text-right"> <?= $lang_all ?></th>
                        </tr>
                    </thead>
                </table>

                <div id="salebox">
                    <table class="table table-hover" width="100%" style="margin-bottom:0;">
                        <tbody style="color:#000;font-size:25px;">
                            <tr ng-repeat="x in listsale">
                                <td width="<?php if ($show_pricepernum == '0') { echo '35%'; } else { echo '60%'; } ?>">
                                    <img ng-if="x.product_image!=''"
                                        ng-src="<?php echo $base_url; ?>/{{x.product_image}}" width="70px"
                                        height="70px">
                                    {{x.product_name}}
                                    <input type="hidden" ng-model="x.product_id">
                                </td>

                                <td width="15%" align="center">
                                    <?php if ($show_discount_text == '0') { ?>
                                    <span ng-if="x.product_price_discount=='0.00'" style="font-size:24px;">
                                        {{x.product_sale_num | number}}
                                    </span>
                                    <span ng-if="x.product_price_discount!='0.00'" style="font-size:30px;">
                                        {{x.product_sale_num | number}} </span>
                                    <?php } else { ?>
                                    <span style="font-size:24px;">{{x.product_sale_num | number}}</span>
                                    <?php } ?>
                                </td>

                                <?php if ($show_pricepernum == '0') { ?>
                                <th width="20%" class="text-right" style="font-size:22px;">
                                    {{(toNum(x.product_price) - toNum(x.product_price_discount)) | number:<?php echo $decimal_print; ?>}}
                                    <?php if ($show_discount_text == '0') { ?>
                                    <p ng-if="x.product_price_discount!='0.00'" style="font-size:16px;margin-bottom:0;">
                                        <span style="color:green;">
                                            {{toNum(x.product_price) | number:<?php echo $decimal_print; ?>}}
                                        </span>
                                        <span style="color:red;"> -{{toNum(x.product_price_discount) | number:2}}
                                        </span>
                                    </p>
                                    <?php } ?>
                                </th>
                                <?php } ?>

                                <td width="20%" class="text-right" style="font-size:22px;">
                                    {{((toNum(x.product_price) - toNum(x.product_price_discount)) * toNum(x.product_sale_num)) | number:<?php echo $decimal_print; ?>}}
                                    <?php if ($show_discount_text == '0') { ?>
                                    <p ng-if="x.product_price_discount!='0.00'" style="font-size:16px;margin-bottom:0;">
                                        <span style="color:green;">
                                            {{(toNum(x.product_price) * toNum(x.product_sale_num)) | number:<?php echo $decimal_print; ?>}}
                                        </span>
                                        <span style="color:red;">
                                            -{{(toNum(x.product_price_discount) * toNum(x.product_sale_num)) | number:2}}
                                        </span>
                                    </p>
                                    <?php } ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <table class="table receipt-totals-table">
                    <tr>
                        <td class="summary-row-lg">ລວມ</td>
                        <td align="right" class="summary-row-lg">{{Sumsalenum() | number }} </td>
                        <td align="right" class="summary-row-lg">
                            {{Sumsaleprice() | number:<?php echo $decimal_print; ?> }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="summary-row-lg">ສ່ວນຫຼຸດທ້າຍບິນ</td>
                        <td align="right" class="summary-row-lg" style="color:red;">
                            -{{toNum(discount_last) | number:<?php echo $decimal_print; ?>}}</td>
                    </tr>
                    <tbody>
                        <tr
                            style="background-color:#0099ff;color:#fff;text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;">
                            <td align="left" class="grand-total-label">ຍອດທັງໝົດ</td>
                            <td colspan="2" align="right" class="grand-total-amount">
                                {{getNetTotal() | number:<?php echo $decimal_print; ?> }}
                            </td>
                        </tr>
                        <tr class="sub-discount-row">
                            <td colspan="2">
                                ຍອດຊື້ກ່ອນຫຼຸດ {{Sumsaleall() | number:2}}
                            </td>
                            <td class="text-right">
                                ສ່ວນຫຼຸດທັ້ງໝົດ <span style="color:red;">-{{Sumsalediscount() | number:2}}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == '4') { ?>
        <div class="col-md-12">
            <center>
                <button class="btn btn-default btn-xs" ng-click="Updateimagemodal()">
                    <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                    <span style="font-family: 'Phetsarath OT';font-size:20px;">ຕັ້ງຄ່າ</span>
                </button>
            </center>
        </div>
        <?php } ?>

        <div class="modal fade" id="updateimagemodal">
            <div class="modal-dialog">
                <div class="modal-content" style="font-size:20px;font-family:'Phetsarath OT',sans-serif;">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" style="font-family:Phetsarath OT;font-size:24px;"><span>ຕັ້ງຄ່າ</span>
                        </h4>
                    </div>
                    <div class="modal-body">
                        <img ng-if="bannerlist[0].image1!=''" src="<?php echo $base_url; ?>/<?php echo $image1; ?>"
                            style="width:50px;height:50px;">
                        <button
                            ng-if="bannerlist[0].image1!='' && bannerlist[0].image2=='' && bannerlist[0].image3=='' && bannerlist[0].image4=='' && bannerlist[0].image5==''"
                            class="btn btn-danger btn-xs" ng-click="Delimage('1')">x</button>
                        <img ng-if="bannerlist[0].image2!=''" src="<?php echo $base_url; ?>/<?php echo $image2; ?>"
                            style="width:50px;height:50px;">
                        <button ng-if="bannerlist[0].image2!=''" class="btn btn-danger btn-xs"
                            ng-click="Delimage('2')">x</button>
                        <img ng-if="bannerlist[0].image3!=''" src="<?php echo $base_url; ?>/<?php echo $image3; ?>"
                            style="width:50px;height:50px;">
                        <button ng-if="bannerlist[0].image3!=''" class="btn btn-danger btn-xs"
                            ng-click="Delimage('3')">x</button>
                        <img ng-if="bannerlist[0].image4!=''" src="<?php echo $base_url; ?>/<?php echo $image4; ?>"
                            style="width:50px;height:50px;">
                        <button ng-if="bannerlist[0].image4!=''" class="btn btn-danger btn-xs"
                            ng-click="Delimage('4')">x</button>
                        <img ng-if="bannerlist[0].image5!=''" src="<?php echo $base_url; ?>/<?php echo $image5; ?>"
                            style="width:50px;height:50px;">
                        <button ng-if="bannerlist[0].image5!=''" class="btn btn-danger btn-xs"
                            ng-click="Delimage('5')">x</button>

                        <form id="uploadImg" enctype="multipart/form-data" method="POST">
                            <div ng-if="bannerlist[0].image1==''" class="form-group">
                                <input type="file" name="image1" accept="image/*" class="form-control" value="">
                            </div>
                            <div ng-if="bannerlist[0].image2==''" class="form-group">
                                <input type="file" name="image2" accept="image/*" class="form-control" value="">
                            </div>
                            <div ng-if="bannerlist[0].image3==''" class="form-group">
                                <input type="file" name="image3" accept="image/*" class="form-control" value="">
                            </div>
                            <div ng-if="bannerlist[0].image4==''" class="form-group">
                                <input type="file" name="image4" accept="image/*" class="form-control" value="">
                            </div>
                            <div ng-if="bannerlist[0].image5==''" class="form-group">
                                <input type="file" name="image5" accept="image/*" class="form-control" value="">
                            </div>
                            <div class="form-group">
                                ຄວາມສູງຂອງພາບ ຄ່າປົກກະຕິ 945
                                <input type="text" id="picheight" name="picheight" class="form-control"
                                    placeholder="945" style="width:120px;font-size:20px;">
                            </div>
                            <div class="form-group">
                                ເວລາໃນການປ່ຽນພາບ ວິນາທີ ຄ່າປົກກະຕິ 5
                                <input type="text" id="changetime" name="changetime" class="form-control"
                                    placeholder="5" style="width:120px;font-size:20px;">
                            </div>
                            <div class="form-group">
                                ຄວາມສູງຂອງກ່ອງສະແດງລາຍການສິນຄ້າ ຄ່າປົກກະຕິ 560
                                <input type="text" id="saleboxheight" name="saleboxheight" class="form-control"
                                    placeholder="560" style="width:120px;font-size:20px;">
                            </div>
                            <div class="form-group">
                                ສະແດງລາຄາຕໍ່ໜ່ວຍ
                                <select class="form-control" id="show_pricepernum" name="show_pricepernum"
                                    style="width:140px;font-size:20px;">
                                    <option value="0">ສະແດງ</option>
                                    <option value="1">ບໍ່ສະແດງ</option>
                                </select>
                            </div>
                            <div class="form-group">
                                ສະແດງຕົວເລກ ລາຄາປົກກະຕິ ແລະ ສ່ວນຫຼຸດຂອງແຕ່ລະລາຍການເມື່ອສິນຄ້າມີສ່ວນຫຼຸດ
                                <select class="form-control" id="show_discount_text" name="show_discount_text"
                                    style="width:140px;font-size:20px;">
                                    <option value="0">ສະແດງ</option>
                                    <option value="1">ບໍ່ສະແດງ</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <button class="btn btn-success" style="font-size:20px;"
                                    type="submit"><?= $lang_save ?></button>
                            </div>
                        </form>

                    </div>
                    <div class="modal-footer"></div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="openchangmoney">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="font-family:'Phetsarath OT',sans-serif;">
                    <div class="modal-body"
                        ng-if="money_change_showcus[0].money_change_showcus!='0.01' && listsale.length==0">
                        <center style="font-size:36px;">
                            <?= $lang_moneyback ?> <br />
                            <span class="text-right" style="color:green;font-size:200px;font-weight:bold;">
                                {{toNum(money_change_showcus[0].money_change_showcus) | number:2}}</span>
                        </center>
                        <table class="table" style="font-size:44px;font-weight:bold;">
                            <tr>
                                <td class="text-right"><?= $lang_getmoneycus ?></td>
                                <td class="text-right">
                                    {{toNum(money_change_showcus[0].money_from_cus_showcus) | number:2}}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-right"> <?= $lang_moneyallget ?></td>
                                <td class="text-right">
                                    -{{toNum(money_change_showcus[0].price_value_showcus) | number:2}}
                                </td>
                            </tr>
                        </table>
                        <br />
                    </div>
                    <div class="modal-footer"></div>
                </div>
            </div>
        </div>

    </div>

</font>

<script>
(function() {
    var app;
    try {
        app = angular.module('firstapp');
    } catch (e) {
        app = angular.module('firstapp', []);
    }

    app.controller('Index', function($scope, $http) {
        var baseUrlClean = "<?php echo $base_url_clean; ?>";

        var isLoadingOrder = false;
        var isLoadingMoney = false;
        var isLoadingQr = false;

        $scope.toNum = function(val) {
            var n = parseFloat(val);
            return isNaN(n) ? 0 : n;
        };

        $scope.money_change_showcus = [{
            money_change_showcus: '0.01',
            money_from_cus_showcus: '0.00',
            price_value_showcus: '0.00'
        }];
        $scope.discount_last = 0;
        $scope.listsale = [];
        $scope.bannerlist = [];
        $scope.roundlist = [];

        $scope.staticQrImage = '';
        $scope.dynamicQrImage = '';
        $scope.currentQRaml = 0;

        $scope.getStaticQrSrc = function() {
            if (!$scope.staticQrImage) return '';
            if (/^https?:\/\//i.test($scope.staticQrImage) || /^data:image\//i.test($scope
                    .staticQrImage)) {
                return $scope.staticQrImage;
            }
            return baseUrlClean + '/' + String($scope.staticQrImage).replace(/^\/+/, '');
        };

        $scope.Sumsalenum = function() {
            var total = 0;
            angular.forEach($scope.listsale || [], function(item) {
                total += $scope.toNum(item.product_sale_num);
            });
            return total;
        };

        $scope.Sumsaleprice = function() {
            var total = 0;
            angular.forEach($scope.listsale || [], function(item) {
                var price = $scope.toNum(item.product_price) - $scope.toNum(item
                    .product_price_discount);
                total += price * $scope.toNum(item.product_sale_num);
            });
            return total;
        };

        $scope.Sumsalediscount = function() {
            var total = 0;
            angular.forEach($scope.listsale || [], function(item) {
                total += $scope.toNum(item.product_sale_num) * $scope.toNum(item
                    .product_price_discount);
            });
            return total + $scope.toNum($scope.discount_last);
        };

        $scope.Sumsaleall = function() {
            var total = 0;
            angular.forEach($scope.listsale || [], function(item) {
                total += $scope.toNum(item.product_sale_num) * $scope.toNum(item.product_price);
            });
            return total;
        };

        $scope.getNetTotal = function() {
            var net = $scope.Sumsaleprice() - $scope.toNum($scope.discount_last);
            return net > 0 ? net : 0;
        };

        $scope.updateQRCode = function(amount) {
            var amt = $scope.toNum(amount);
            if (amt <= 0 || isLoadingQr) return;
            if ($scope.currentQRaml === amt && $scope.dynamicQrImage) return;

            isLoadingQr = true;
            $scope.currentQRaml = amt;

            $http.post(baseUrlClean + "/home/get_dynamic_qr_ajax", {
                amount: amt
            }).then(function(response) {
                var data = response.data;
                if (data && data.status === 'success') {
                    if (data.qr_image) {
                        $scope.dynamicQrImage = data.qr_image;
                    }
                    if (data.owner_qr) {
                        $scope.staticQrImage = data.owner_qr;
                    }
                }
            }, function(error) {
                console.error("Error generating dynamic QR code:", error);
            }).finally(function() {
                isLoadingQr = false;
            });
        };

        $scope.$watch(function() {
            return $scope.getNetTotal();
        }, function(newVal) {
            if (newVal !== undefined && newVal > 0) {
                $scope.updateQRCode(newVal);
            }
        });

        $scope.Showlistorder = function() {
            if (isLoadingOrder) return;
            isLoadingOrder = true;
            $http.post(baseUrlClean + "/sale/Salepic/showlistorder", {}).then(function(response) {
                $scope.listsale = Array.isArray(response.data) ? response.data : [];
            }, function() {
                // Keep previous list on transient error/timeout
            }).finally(function() {
                isLoadingOrder = false;
            });
        };
        $scope.Showlistorder();

        setInterval(function() {
            $scope.Showlistorder();
        }, 2000);

        $scope.Updateimagemodal = function() {
            $('#updateimagemodal').modal('show');
            if ($scope.bannerlist && $scope.bannerlist[0]) {
                $("#changetime").val($scope.bannerlist[0].changetime);
                $("#picheight").val($scope.bannerlist[0].picheight);
                $("#saleboxheight").val($scope.bannerlist[0].saleboxheight);
                $("#show_discount_text").val($scope.bannerlist[0].show_discount_text);
                $("#show_pricepernum").val($scope.bannerlist[0].show_pricepernum);
            }
        };

        $(document).ready(function() {
            $('#uploadImg').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: baseUrlClean + '/Home/Addimgbanner',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $("#uploadImg")[0].reset();
                        $('#updateimagemodal').modal('hide');
                        location.reload();
                    },
                    error: function(data) {
                        console.error("Upload error:", data);
                    }
                });
            });
        });

        $scope.bannerlist = [];
        $scope.Showbannerlist = function() {
            $http.post(baseUrlClean + "/home/Getimgbanner", {}).then(function(response) {
                $scope.bannerlist = Array.isArray(response.data) ? response.data : [];
                $("#myCarousel").css("display", "block");
                $("#money_change_showcus").css("display", "block");
            }, function() {
                $("#money_change_showcus").css("display", "block");
            });
        };
        $scope.Showbannerlist();

        $scope.Delimage = function(x) {
            $http.post(baseUrlClean + "/home/Delimage", {
                image: x
            }).then(function() {
                $scope.Showbannerlist();
            });
        };

        $scope.Showmoney_change = function() {
            if (isLoadingMoney) return;
            isLoadingMoney = true;

            $http.post(baseUrlClean + "/sale/Salepic/showmoneychange", {}).then(function(response) {
                if (Array.isArray(response.data) && response.data.length > 0) {
                    $scope.money_change_showcus = response.data;
                }
            });

            $http.post(baseUrlClean + "/sale/Salepic/Sesdiscount2", {}).then(function(response) {
                $scope.discount_last = $scope.toNum(response.data);
            });

            $http.post(baseUrlClean + "/sale/Salepic/showcusnamescore", {}).then(function(response) {
                $scope.showcusnamescore = response.data;
            })['finally'](function() {
                isLoadingMoney = false;
            });
        };

        setInterval(function() {
            $scope.Showmoney_change();

            if ($scope.money_change_showcus && $scope.money_change_showcus[0] &&
                $scope.money_change_showcus[0].money_change_showcus != '0.01' &&
                (!$scope.listsale || $scope.listsale.length === 0)) {
                $('#openchangmoney').modal('show');
            } else {
                $('#openchangmoney').modal('hide');
            }

            setTimeout(function() {
                var objDiv = document.getElementById("salebox");
                if (objDiv) {
                    objDiv.scrollTop = objDiv.scrollHeight;
                }
            }, 10);

        }, 2000);

        $scope.Getround = function() {
            $http.post(baseUrlClean + "/salesetting/round_setting/getround", {}).then(function(
                response) {
                $scope.roundlist = response.data;
            });
        };
        $scope.Getround();

        $scope.digits_count = function(n) {
            var num = $scope.toNum(n);
            var count = 0;
            if (num >= 1) ++count;
            while (num / 10 >= 1) {
                num /= 10;
                ++count;
            }
            return count;
        };
    });
})();
</script>