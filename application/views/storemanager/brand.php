<style>
.qr-pair-wrap {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 12px;
    font-family: 'Phetsarath OT', sans-serif;
}

.bcel-qr-card {
    display: inline-block;
    text-align: center;
    padding: 12px 14px;
    border: 2px dashed #007bff;
    border-radius: 14px;
    background-color: #ffffff;
    font-family: 'Phetsarath OT', sans-serif;
    width: 190px;
    box-sizing: border-box;
}

.bcel-qr-title {
    color: #15803d;
    font-weight: 700;
    font-size: 14px;
    line-height: 1.3;
    margin-bottom: 8px;
    font-family: 'Phetsarath OT', sans-serif;
}

.bcel-qr-title small {
    display: block;
    font-size: 13px;
    font-weight: 700;
}

.bcel-qr-card img {
    display: block;
    margin: 0 auto;
    width: 150px;
    height: 150px;
    object-fit: contain;
}
</style>


<div class="col-md-12" ng-app="firstapp" ng-controller="Index">




    <div class="panel panel-default col-md-12">
        <div class="panel-body">


            <!--
<button class="btn btn-primary" ng-click="Openmodal()"><?=$lang_addbrand?> +</button>
<hr />
<input type="text" ng-model="search" name="" placeholder="ค้นหา" class="form-control" style="width: 200px;">
<br />-->
            <table id="headerTable" class="table table-hover" ng-repeat="x in list">
                <thead style="background-color: #eee;">
                    <tr>
                        <th>Logo</th>
                        <th><?=$lang_brandname?></th>
                        <th><?=$lang_address?></th>
                        <th><?=$lang_tax?></th>


                        <th style="width: 10px;"><?=$lang_edit?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>

                            <form class="form-inline">
                                <img ng-if="x.owner_logo != ''" ng-src="<?php echo $base_url;?>/{{x.owner_logo}}"
                                    style="height: 50px;">


                                <!-- <button class="btn btn-info"
                                    ng-click="Updatelogomodal(x)"><?php echo $lang_smb_1;?>
                                </button> -->



                                <select class="form-control" ng-change="Logoonslip(x)" ng-model="x.logoonslip">
                                    <option value="0"><?php echo $lang_smb_2;?></option>
                                    <option value="1"><?php echo $lang_smb_3;?></option>
                                </select>

                            </form>


                        </td>


                        <td>{{x.owner_name}}</td>
                        <td>
                            {{x.owner_address}}



                            Tel: {{x.tel}}
                        </td>
                        <td>{{x.owner_tax_number}}</td>

                        <!--
                        <td>
                            <button class="btn btn-warning btn-xs" ng-click="Openmodaledit(x)"><?=$lang_edit?></button>
                        </td>
					            -->
                    </tr>



                    <tr>

                        <td colspan="5" style="text-align: center;">

                            <?php echo $lang_smb_4;?>
                            <input ng-model="x.youtube_url_forcus" class="form-control"
                                placeholder="https://www.youtube.com/watch?v=YBPdxZLersk <?php echo $lang_smb_5;?>">
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <button class="btn btn-success btn-lg"
                                ng-click="Updatefooter_slip(x)"><?php echo $lang_save;?></button>


                        </td>
                    </tr>



                    <tr>

                        <td colspan="6" style="text-align: center;">

                            <div>
                                <form action="<?php echo $base_url; ?>/storemanager/brand/savecolortheme" method="post">
                                    <input type="color" id="color_theme" name="color_theme"
                                        value="<?php echo $_SESSION['color_theme'];?>">
                                    <label for="color_theme">Theme</label>
                                    <input type="submit" value="<?php echo $lang_save;?> Theme" class="btn btn-success">
                                </form>
                            </div>


                            <br />
                            <br />

                            <button class="btn btn-warning" ng-click="Updatefontc2mmodal()">
                                <?php echo $lang_smb_6;?> (<?php echo $_SESSION['fontc2m'];?>)</button>

                            <button class="btn btn-warning" ng-click="Updatefontslipmodal()">
                                <?php echo $lang_smb_7;?>(<?php echo $_SESSION['fontslip'];?>)</button>




                            <br />
                            <br />
                            <button class="btn btn-info" ng-click="Updatebgimgmodal(x)">
                                <?php echo $lang_smb_8;?></button>
                            <hr />
                            <img class="img" ng-if="x.owner_bgimg != ''"
                                ng-src="<?php echo $base_url;?>/{{x.owner_bgimg}}" style="max-width: 300px;">



                        </td>
                    </tr>
                </tbody>

            </table>

            <table id="headerTable2" class="table table-hover" ng-repeat="x in list">
                <thead style="background-color: #eee;">
                    <tr>
                        <th>QR ຮ້ານ</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- <tr>
                        <td>


                            <img ng-if="x.owner_qr != ''" ng-src="<?php echo $base_url;?>/{{x.owner_qr}}"
                                style="height:50px;">


                            <button class="btn btn-warning" type="button" ng-click="Updateqrmodal(x)">
                                ປ່ຽນ QR ຮ້ານ
                            </button>
                        </td>
                    </tr> -->
                    <!-- update -->
                    <!-- <tr>
                        <td>
                            <img ng-if="x.owner_qr != ''" ng-src="<?php echo $base_url; ?>/{{x.owner_qr}}"
                                style="height:50px;">

                            <span ng-if="x.owner_emvco_string" class="badge badge-success"
                                style="margin-left:5px; background-color:#198754; color:#ffffff; padding:3px 8px; border-radius:4px; font-family:'Phetsarath OT', sans-serif;">
                                EMVCo Ready
                            </span>

                            <button class="btn btn-warning" type="button" ng-click="Updateqrmodal(x)">
                                ປ່ຽນ QR ຮ້ານ
                            </button>
                        </td>
                    </tr> -->

                    <!-- <tr>
                        <td>
                            <img ng-if="x.owner_qr != ''" ng-src="<?php echo $base_url; ?>/{{x.owner_qr}}"
                                style="height:50px;">

                            <span ng-if="x.owner_emvco_string" class="badge badge-success"
                                style="margin-left:5px; background-color:#198754; color:#ffffff; padding:4px 8px; border-radius:4px; font-family:'Phetsarath OT', sans-serif;"
                                title="{{x.owner_emvco_string}}">
                                QR image
                            </span>

                            <button class="btn btn-warning" type="button" ng-click="Updateqrmodal(x)">
                                ປ່ຽນ QR ຮ້ານ
                            </button>
                        </td>
                    </tr> -->

                    <tr>
                        <td>
                            <div class="qr-pair-wrap">
                                <!-- 1. Saved QR image from owner_qr -->
                                <div ng-if="x.owner_qr" class="bcel-qr-card">
                                    <div class="bcel-qr-title">
                                        ສະແກນຈ່າຍຜ່ານ QR ຮ້ານ ແບບໃສ່ຈຳນວນ
                                        <small>QR Image</small>
                                    </div>
                                    <img ng-src="<?php echo $base_url; ?>/{{x.owner_qr}}" alt="Owner QR Image">
                                </div>

                                <!-- 2. EMVCo string rendered as a QR image -->
                                <div ng-if="x.owner_emvco_string" class="bcel-qr-card"
                                    style="font-family: 'Phetsarath OT', sans-serif;">
                                    <div class="bcel-qr-title"
                                        style="color: #dc2626; font-family: 'Phetsarath OT', sans-serif;">
                                        ສະແກນຈ່າຍຜ່ານ QR ຮ້ານ ແບບ link ມູນຄ່າ auto
                                        <small
                                            style="color: #dc2626; font-family: 'Phetsarath OT', sans-serif;">(Dynamic)</small>
                                    </div>
                                    <emvco-qr-img payload="x.owner_emvco_string" size="150"></emvco-qr-img>
                                </div>

                                <div style="margin-top: 8px; font-family: 'Phetsarath OT', sans-serif;">
                                    <button class="btn btn-warning btn-sm" type="button" ng-click="Updateqrmodal(x)">
                                        ປ່ຽນ QR ຮ້ານ
                                    </button>
                                </div>
                        </td>
                    </tr>

                    <!-- update -->
                </tbody>
            </table>





            <!-- <hr />
<button id="btnExport" class="btn btn-default" onclick="fnExcelReport();"> <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
<?=$lang_downloadexcel?> </button> -->

        </div>
    </div>









    <div class="panel panel-default col-md-12">
        <div class="panel-body">




            <button class="btn btn-primary btn-lg" ng-click="Addbranch()">
                <?php echo $lang_smb_9;?></button>
            <br /><br />
            <table id="headerTable" class="table table-hover">

                <tbody>

                    <tr ng-repeat="x in datalist">

                        <td>{{x.branch_name}}</td>
                        <td>{{x.branch_address}}</td>
                        <td>{{x.branch_tel}}</td>
                        <td><button ng-if="x.branch_id!='1'" class="btn btn-xs btn-warning"
                                ng-click="Editebranch(x)">แก้ไข</button></td>


                    </tr>
                </tbody>
            </table>


        </div>


    </div>







    <div class="modal fade" id="modalstore">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?=$lang_addbrand?></h4>
                </div>
                <div class="modal-body">







                    <fieldset>
                        <div class="form-group">
                            <?=$lang_brandname?>
                            <input class="form-control" placeholder="<?=$lang_brandname?>" ng-model="owner_name"
                                type="text" style="height: 50px;font-size: 20px;">
                        </div>

                        <div class="form-group">
                            <?=$lang_tax?>
                            <input class="form-control" placeholder="<?=$lang_tax?>" ng-model="owner_tax_number"
                                type="text" style="height: 50px;font-size: 20px;">
                        </div>





                        <div class="form-group">
                            <?=$lang_address?>
                            <textarea name="owner_address" class="form-control" placeholder="<?=$lang_address?>"
                                ng-model="owner_address" style="height: 70px;font-size: 20px;">
</textarea>
                        </div>





                        <div class="col-md-12">
                            <br />
                        </div>


                        <div class="form-group">
                            <input class="form-control" placeholder="<?=$lang_tel?>" ng-model="tel" type="text"
                                style="height: 50px;font-size: 20px;">
                        </div>


                        <input id="submit" class="btn btn-lg btn-success btn-block" type="submit" ng-click="Addbrand()"
                            value="<?=$lang_addbrand?>" ng-hide="foredit">

                        <input id="submit" class="btn btn-lg btn-success btn-block" type="submit" ng-click="Editbrand()"
                            value="<?=$lang_confirm?>" ng-show="foredit">

                    </fieldset>








                </div>
                <div class="modal-footer">


                </div>
            </div>
        </div>
    </div>






    <div class="modal fade" id="updatelogomodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Logo Upload</h4>
                </div>
                <div class="modal-body">


                    <form id="uploadImg" enctype="multipart/form-data" method="POST">
                        <div class="form-group">

                            <input type="hidden" name="owner_id" value="{{owner_id_logo}}">
                            <input type="file" name="owner_logo" accept="image/*" class="form-control" value="">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-success" type="submit"><?=$lang_save?> logo</button>
                        </div>
                    </form>


                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>

    <!-- change QR payment -->

    <!-- QR Upload Modal -->

    <!-- <div class="modal fade" id="updateqrmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ອັບໂຫຼດ QR</h4>
                </div>
                <div class="modal-body">
                    <form id="uploadQrImg">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>ອັບໂຫຼດ QR Code </label>
                                <input type="file" name="owner_qr" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="submit-btn btn btn-primary">ບັນທຶກ QR Code</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->

    <div class="modal fade" id="updateqrmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="font-family: 'Phetsarath OT';">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ອັບໂຫຼດ QR</h4>
                </div>
                <div class="modal-body">
                    <form id="uploadQrImg" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>ອັບໂຫຼດ QR Code</label>
                                <input type="file" name="owner_qr" class="form-control" accept="image/*" required>
                            </div>
                            <!-- <div class="form-group">
                                <label for="qr_emvco_input">EMVCo QR String</label>
                                <input type="text" id="qr_emvco_input" name="owner_emvco_string" class="form-control"
                                    placeholder="Auto-filled on select, or paste 000201... manually">
                            </div> -->
                            <!--  -->
                            <div class="form-group" style="font-family: 'Phetsarath OT', sans-serif;">
                                <label for="qr_emvco_input">EMVCo QR String</label>
                                <input type="text" id="qr_emvco_input" name="owner_emvco_string" class="form-control"
                                    placeholder="Auto-filled from selected QR image" disabled>
                            </div>
                            <!--  -->


                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="submit-btn btn btn-primary">ບັນທຶກ QR Code</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- change QR payment -->









    <div class="modal fade" id="updatefontc2mmodal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $lang_smb_10;?></h4>
                </div>
                <div class="modal-body" style="font-size:20px;">

                    <table class="table table-hover table-bodered">
                        <tr ng-repeat="x in fontfamily_json">
                            <td>
                                <button class="btn btn-success"
                                    ng-click="Selectfontc2m(x)"><?php echo $lang_select;?></button>
                            </td>
                            <td style="font-family: '{{x.fontname}}'">{{x.fontname}}</td>
                            <td style="font-family: '{{x.fontname}}'"><?php echo $lang_smb_11;?></td>
                        </tr>
                    </table>


                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>







    <div class="modal fade" id="updatefontslipmodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $lang_smb_12;?></h4>
                </div>
                <div class="modal-body" style="font-size:20px;">

                    <table class="table table-hover table-bodered">
                        <tr ng-repeat="x in fontfamily_json">
                            <td>
                                <button class="btn btn-success"
                                    ng-click="Selectfontslip(x)"><?php echo $lang_select;?></button>
                            </td>
                            <td>{{x.fontname}}</td>
                            <td style="font-family: '{{x.fontname}}'"><?php echo $lang_smb_11;?></td>
                        </tr>
                    </table>


                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>












    <div class="modal fade" id="addbranchmodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $lang_smb_13;?></h4>
                </div>
                <div class="modal-body">

                    <input type="text" class="form-control" ng-model="branch_name"
                        placeholder="<?php echo $lang_brandname;?>">
                    <br />
                    <textarea class="form-control" ng-model="branch_address"
                        placeholder="<?php echo $lang_address;?>"></textarea>
                    <br />
                    <input type="text" class="form-control" ng-model="branch_tel" placeholder="<?php echo $lang_tel;?>">
                    <br />

                    <select class="form-control" ng-model="branch_type" style="width:200px;">
                        <option value="0"><?php echo $lang_smb_14;?></option>
                        <option value="1"><?php echo $lang_smb_15;?></option>
                    </select>
                    <br />
                    <button class="btn btn-success" ng-click="Saveaddbranch()"><?php echo $lang_save;?></button>

                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="editebranchmodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo $lang_smb_16;?></h4>
                </div>
                <div class="modal-body">

                    <input type="text" class="form-control" ng-model="branch_name"
                        placeholder="<?php echo $lang_brandname;?>">
                    <br />
                    <textarea class="form-control" ng-model="branch_address"
                        placeholder="<?php echo $lang_address;?>"></textarea>
                    <br />
                    <input type="text" class="form-control" ng-model="branch_tel" placeholder="<?php echo $lang_tel;?>">
                    <br />
                    <select class="form-control" ng-model="branch_type" style="width:200px;">
                        <option value="0"><?php echo $lang_smb_14;?></option>
                        <option value="1"><?php echo $lang_smb_15;?></option>
                    </select>
                    <br />

                    <button class="btn btn-success" ng-click="Saveeditebranch()"><?php echo $lang_save;?></button>

                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>










    <div class="modal fade" id="updatebgimgmodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Image Background</h4>
                </div>
                <div class="modal-body">


                    <form id="uploadbgImg" enctype="multipart/form-data" method="POST">
                        <div class="form-group">

                            <input type="hidden" name="owner_id" value="{{owner_id_bgimg}}">
                            <input type="file" name="owner_bgimg" accept="image/*" class="form-control" value="">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-success" type="submit"><?=$lang_save?></button>
                        </div>
                    </form>


                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>






</div>


<script>
var app = angular.module('firstapp', []);
// add new with emvco string ==========================
app.directive('emvcoQrImg', function() {
    function renderViaGlobalQrLib(value, pxSize) {
        if (typeof qrcode !== 'function') {
            return '';
        }
        var qr = qrcode(0, 'M');
        qr.addData(value, 'Byte');
        qr.make();

        var moduleCount = qr.getModuleCount();
        var cellSize = Math.max(2, Math.floor(pxSize / moduleCount));
        return qr.createDataURL(cellSize, 4);
    }

    function renderViaFallback(value, pxSize) {
        return 'https://quickchart.io/qr?size=' + pxSize + '&margin=1&text=' + encodeURIComponent(value);
    }

    return {
        restrict: 'E',
        scope: {
            payload: '=',
            size: '@'
        },
        template: '<img ng-if="qrSrc" ng-src="{{qrSrc}}" alt="EMVCo QR" style="display:block; margin:0 auto; height:auto;" ng-style="{\'max-width\': (size || 150) + \'px\', width: \'100%\'}">',
        link: function(scope) {
            function updateQr() {
                var value = (scope.payload || '').trim();
                var pxSize = parseInt(scope.size, 10) || 150;

                if (!value) {
                    scope.qrSrc = '';
                    return;
                }

                try {
                    var dataUrl = renderViaGlobalQrLib(value, pxSize);
                    scope.qrSrc = dataUrl || renderViaFallback(value, pxSize);
                } catch (e) {
                    console.warn('emvcoQrImg local encode failed, using fallback:', e);
                    scope.qrSrc = renderViaFallback(value, pxSize);
                }
            }

            scope.$watch('payload', updateQr);
            scope.$watch('size', updateQr);
        }
    };
});
// add new with emvco string ==========================

app.controller('Index', function($scope, $http, $location) {
    $scope.bankaccount = '';
    $scope.cfwd = false;
    $scope.foredit = false;

    $scope.owner_name = '';
    $scope.owner_tax_number = '';
    $scope.owner_address = '';
    $scope.tel = '';
    $scope.owner_vat = '0';
    $scope.owner_vat_status = '0';



    $scope.Openmodal = function() {
        $('#modalstore').modal('show');
        $scope.foredit = false;
    };


    $scope.Openmodaledit = function(x) {
        $('#modalstore').modal('show');

        $scope.foredit = true;

        $scope.owner_id = x.owner_id;
        $scope.owner_name = x.owner_name;
        $scope.owner_tax_number = x.owner_tax_number;
        $scope.owner_address = x.owner_address;
        $scope.owner_vat = x.owner_vat;
        $scope.owner_vat_status = x.owner_vat_status;
        $scope.tel = x.tel;

    };


    $scope.get = function() {

        $http.get('Brand/get')
            .then(function(response) {
                $scope.list = response.data;

            });
    };
    $scope.get();



    $scope.getbranch = function() {

        $http.get('Brand/getbranch')
            .then(function(response) {
                $scope.datalist = response.data;

            });
    };
    $scope.getbranch();



    $scope.Addbrand = function() {

        if ($scope.owner_name != '' && $scope.owner_address != '' && $scope.tel != '') {
            $http.post("Brand/Add", {
                owner_name: $scope.owner_name,
                owner_tax_number: $scope.owner_tax_number,
                owner_address: $scope.owner_address,
                owner_vat: $scope.owner_vat,
                owner_vat_status: $scope.owner_vat_status,
                tel: $scope.tel
            }).success(function(data) {
                toastr.success('<?=$lang_success?>');
                $scope.get();
                $('#modalstore').modal('hide');
                $scope.foredit = false;
            });
        } else {
            toastr.warning('<?=$lang_plz?>');
        }


    };




    $scope.Addbranch = function() {
        $scope.branch_name = '';
        $scope.branch_address = '';
        $scope.branch_tel = '';
        $scope.branch_type = '0';
        $('#addbranchmodal').modal('show');
    };



    $scope.Saveaddbranch = function() {
        if ($scope.branch_name != '' && $scope.branch_address != '' && $scope.branch_tel != '') {
            $http.post("Brand/addbranch", {
                branch_name: $scope.branch_name,
                branch_address: $scope.branch_address,
                branch_tel: $scope.branch_tel,
                branch_type: $scope.branch_type
            }).success(function(data) {
                toastr.success('<?=$lang_success?>');
                $scope.getbranch();
                $('#addbranchmodal').modal('hide');
            });

        } else {
            toastr.warning('<?=$lang_plz?>');
        }


    };




    $scope.Editebranch = function(x) {
        $scope.branch_name = x.branch_name;
        $scope.branch_address = x.branch_address;
        $scope.branch_tel = x.branch_tel;
        $scope.branch_id = x.branch_id;
        $scope.branch_type = x.branch_type;
        $('#editebranchmodal').modal('show');
    };


    $scope.Saveeditebranch = function() {
        if ($scope.branch_name != '' && $scope.branch_address != '' && $scope.branch_tel != '') {
            $http.post("Brand/editebranch", {
                branch_id: $scope.branch_id,
                branch_name: $scope.branch_name,
                branch_address: $scope.branch_address,
                branch_tel: $scope.branch_tel,
                branch_type: $scope.branch_type
            }).success(function(data) {
                toastr.success('<?=$lang_success?>');
                $scope.getbranch();
                $('#editebranchmodal').modal('hide');
            });

        } else {
            toastr.warning('<?=$lang_plz?>');
        }


    };



    $scope.Updatelogomodal = function(x) {

        $scope.owner_id_logo = x.owner_id;
        $('#updatelogomodal').modal('show');

    };


    $(document).ready(function(e) {
        $('#uploadImg').on('submit', (function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: 'Brand/Addimg',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    $("#uploadImg")[0].reset();
                    $scope.get();
                    $('#updatelogomodal').modal('hide');
                },
                error: function(data) {
                    console.log("error");
                    console.log(data);
                }
            });
        }));


    });

    // add new with emvco string ==========================
    $scope.qrModalData = {
        owner_id: '',
        owner_emvco_string: ''
    };

    function decodeQrFromFile(file) {
        return new Promise(function(resolve) {
            if (!file || typeof jsQR !== 'function') {
                resolve('');
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                var img = new Image();
                img.onload = function() {
                    var maxSide = 1000;
                    var scale = Math.min(1, maxSide / Math.max(img.width, img.height));
                    var width = Math.max(1, Math.round(img.width * scale));
                    var height = Math.max(1, Math.round(img.height * scale));

                    var canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;

                    var ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    var imageData = ctx.getImageData(0, 0, width, height);
                    var decoded = jsQR(imageData.data, width, height, {
                        inversionAttempts: 'attemptBoth'
                    });

                    resolve(decoded && decoded.data ? decoded.data.trim() : '');
                };
                img.onerror = function() {
                    resolve('');
                };
                img.src = e.target.result;
            };
            reader.onerror = function() {
                resolve('');
            };
            reader.readAsDataURL(file);
        });
    }

    $scope.Updateqrmodal = function(x) {
        if (!x) {
            return;
        }

        $scope.activeQrOwnerId = x.owner_id;
        $scope.activeQrRow = x;
        $scope.qrModalData = {
            owner_id: x.owner_id,
            owner_emvco_string: x.owner_emvco_string || ''
        };

        var emvcoInput = document.getElementById('qr_emvco_input');
        if (emvcoInput) {
            emvcoInput.value = x.owner_emvco_string || '';
        }

        var fileInput = document.querySelector('#uploadQrImg input[name="owner_qr"]');
        if (fileInput) {
            fileInput.value = '';
            fileInput.onchange = function() {
                var file = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
                if (!file) {
                    return;
                }

                decodeQrFromFile(file).then(function(emvcoText) {
                    if (emvcoText) {
                        $scope.$applyAsync(function() {
                            $scope.qrModalData.owner_emvco_string = emvcoText;
                        });
                        if (emvcoInput) {
                            emvcoInput.value = emvcoText;
                        }
                    }
                });
            };
        }

        $('#updateqrmodal').modal('show');
    };

    $(document).off('submit', '#uploadQrImg').on('submit', '#uploadQrImg', function(e) {
        e.preventDefault();

        var url = '<?php echo $base_url; ?>/storemanager/brand/addqr_with_emvco';
        var formData = new FormData(this);
        var ownerId = $scope.activeQrOwnerId || ($scope.qrModalData && $scope.qrModalData.owner_id) ||
            '';
        formData.set('owner_id', ownerId);

        var emvcoInput = document.getElementById('qr_emvco_input');
        var emvcoVal = emvcoInput ?
            emvcoInput.value.trim() :
            (($scope.qrModalData && $scope.qrModalData.owner_emvco_string) || '').trim();
        formData.set('owner_emvco_string', emvcoVal);

        var langSuccess =
            <?php echo json_encode(isset($lang_success) ? $lang_success : 'ບັນທຶກສຳເລັດ'); ?>;
        var langError =
            <?php echo json_encode(isset($lang_error) ? $lang_error : 'ບັນທຶກບໍ່ສຳເລັດ'); ?>;

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                var isSuccess = !res || res.status === 'success' || res.status === true ||
                    res.success === true;
                if (!isSuccess) {
                    toastr.error((res && res.message) || langError);
                    return;
                }

                var newEmvco = (res && res.emvco_string !== undefined && res
                        .emvco_string !== null) ?
                    String(res.emvco_string).trim() :
                    emvcoVal;

                var returnedQr = (res && (res.path || res.owner_qr || res.qr_path || res
                    .image)) || '';
                var currentQr = ($scope.activeQrRow && $scope.activeQrRow.owner_qr) || '';
                var baseQrPath = String(returnedQr || currentQr).split('?')[0].replace(
                    /^\/+/, '');
                var bustedQrPath = baseQrPath ? (baseQrPath + '?_t=' + Date.now()) : '';

                function applyRowUpdates() {
                    if ($scope.qrModalData) {
                        $scope.qrModalData.owner_emvco_string = newEmvco;
                    }

                    if ($scope.activeQrRow) {
                        if (bustedQrPath) {
                            $scope.activeQrRow.owner_qr = bustedQrPath;
                        }
                        $scope.activeQrRow.owner_emvco_string = newEmvco;
                    }

                    var listCandidates = [$scope.datalist, $scope.storeList, $scope.list,
                        $scope.data
                    ];
                    for (var i = 0; i < listCandidates.length; i++) {
                        var arr = listCandidates[i];
                        if (Array.isArray(arr)) {
                            for (var j = 0; j < arr.length; j++) {
                                var row = arr[j];
                                if (row && String(row.owner_id) === String(ownerId)) {
                                    if (bustedQrPath) {
                                        row.owner_qr = bustedQrPath;
                                    }
                                    row.owner_emvco_string = newEmvco;
                                }
                            }
                        }
                    }
                }

                if (!$scope.$$phase) {
                    $scope.$apply(applyRowUpdates);
                } else {
                    applyRowUpdates();
                }

                toastr.success((res && res.message) || langSuccess);
                $('#updateqrmodal').modal('hide');
            },
            error: function(xhr, status, err) {
                console.error('Upload failed:', status, err, xhr.responseText);
                toastr.error(langError);
            }
        });
    });


    // add new with emvco string ==========================




    $scope.fontfamily_json = <?php echo $fontfamily_json;?>;


    $scope.Updatefontc2mmodal = function() {
        $('#updatefontc2mmodal').modal('show');

    };




    $scope.Updatefontslipmodal = function() {

        $('#updatefontslipmodal').modal('show');

    };




    $scope.Updatebgimgmodal = function(x) {

        $scope.owner_id_bgimg = x.owner_id;
        $('#updatebgimgmodal').modal('show');

    };


    $(document).ready(function(e) {
        $('#uploadbgImg').on('submit', (function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: 'Brand/Addbgimg',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    $("#uploadbgImg")[0].reset();
                    $scope.get();
                    $('#updatebgimgmodal').modal('hide');
                },
                error: function(data) {
                    console.log("error");
                    console.log(data);
                }
            });
        }));


    });





    $scope.Logoonslip = function(x) {

        $http.post("Brand/logoonslip", {
            logoonslip: x.logoonslip
        }).success(function(data) {
            toastr.success('<?=$lang_success?>');
            $scope.get();

        });

    }


    $scope.Selectfontc2m = function(x) {

        $http.post("Brand/fontc2m", {
            fontc2m: x.fontname
        }).success(function(data) {

            location.reload();
        });

    }






    $scope.Selectfontslip = function(x) {

        $http.post("Brand/fontslip", {
            fontslip: x.fontname
        }).success(function(data) {

            location.reload();
        });

    }








    $scope.Editbrand = function() {
        if ($scope.owner_name != '' && $scope.owner_address != '' && $scope.tel != '') {
            $http.post("Brand/Edit", {
                owner_id: $scope.owner_id,
                owner_name: $scope.owner_name,
                owner_tax_number: $scope.owner_tax_number,
                owner_address: $scope.owner_address,
                owner_vat: $scope.owner_vat,
                owner_vat_status: $scope.owner_vat_status,
                tel: $scope.tel
            }).success(function(data) {
                toastr.success('<?=$lang_success?>');
                $scope.get();
                $scope.getbranch();
                $('#modalstore').modal('hide');
            });

        } else {
            toastr.warning('<?=$lang_plz?>');
        }


    };





    $scope.Updatefooter_slip = function(x) {
        $http.post("Brand/Updatefooter_slip", {
            owner_id: x.owner_id,
            footer_slip: x.footer_slip,
            youtube_url_forcus: x.youtube_url_forcus
        }).success(function(data) {
            toastr.success('<?=$lang_success?>');
            $scope.get();
        });


    };







});
</script>