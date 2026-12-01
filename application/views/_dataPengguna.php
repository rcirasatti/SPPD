<script>
    model.masterModel = {
        IDPENGGUNA : "",
        NIP        :"",
        NAMALENGKAP: "",
        ALAMAT     :"",
        NOHP       :"",
        GMAIL      :"",
        IDJABATAN  :"",
        JABATAN    :"",
        KETERANGAN :"",
        IDUSER     :"",
        USERNAME   :"",
        PASSWORD   :"",
        selectJabatan:[],
        SELECTFILTERVALUE:[{name: 'NAMALENGKAP', value: 'NAMALENGKAP'},{name: 'IDPENGGUNA', value: 'IDPENGGUNA'}],
    }
    var material = {
        Recordmaterial: ko.mapping.fromJS(model.masterModel),
        Listmaterial: ko.observableArray([]),
        Mode: ko.observable(''),
        Flagh: ko.observable(''),
        FilterText: ko.observable(''),
        DataFilter: ko.observableArray(['NAMALENGKAP']),
        FilterValue: ko.observable('NAMALENGKAP'),
    }
    material.back = function(tab){
        material.Mode('');
        material.selectsJabatan();
        material.grid.ajax.reload( null, false );
        $("input[name=txtIDPENGGUNA]").attr("disabled", false);
        ko.mapping.fromJS(model.masterModel, material.Recordmaterial);
        model.activetab(tab);    
    }
    material.selectdata = function(id) {
        ajaxPost("<?php echo site_url('Pengguna/getDataSelect') ?>", {id: id}, function (res) {
            material.back(0);
            $("input[name=txtIDPENGGUNA]").attr("disabled", true);
            ko.mapping.fromJS(res[0], material.Recordmaterial);
            material.Mode("Update");
        });
    }
    material.save = function(){
        model.Processing(true);
        var url = "<?php echo base_url('Pengguna/save') ?>";
        if(material.Mode() === 'Update')
            url = "<?php echo base_url('Pengguna/update') ?>";
        ajaxPost(url, material.Recordmaterial, function (res) {
            if (res.result == "OK" || material.Mode() == "Update"){
                if (res.result == "OK") {// statement
                    material.back(1);
                    swal({ title: "Good job!",
                        text: "Added new <?= $title ?>!",
                        icon: "success",
                    });
                } 
                if (material.Mode() == "Update") { 
                    material.back(1);
                    swal({ title: "Good job!",
                        text: "Updated <?= $title ?>!",
                        icon: "success",
                    });
                }
            } else {
                swal({ title: "Warning!",
                    text: res.result,
                    icon: "warning",
                });
            }
            model.Processing(false);
        });
    }
    material.remove = function(id){
        swal({
            title: "Are you sure?",
            text: "Delete <?= $title; ?>!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
            closeOnConfirm: false,
        }, function(isConfirm){
            if (isConfirm) {
                ajaxPost("<?php echo base_url('Pengguna/delete') ?>", {id: id}, function (res) {
                    material.back(1);
                    swal("Deleted!", "Deleted <?= $title; ?>", "success");
                });
            }
        });
    }
    material.selectsJabatan = function() {
        url = "<?php echo base_url('Pengguna/selectJabatan') ?>",
        ajaxPost(url, material.Recordmaterial, function (res) {
            $.each(res, function(i, item) {
                var selectJabatan = res[i];
                material.Recordmaterial.selectJabatan.push(selectJabatan);
            });
        });
    }
    material.edituser = function(id) {
        ajaxPost("<?php echo site_url('Users/getDataSelect') ?>", {idpengguna: id}, function (res) {
            if (!res.length) {
                swal({ title: "Warning!", text: "Pengguna ini belum punya akun.", icon: "warning" });
                return;
            }
            material.back(0);
            $("input[name=txtIDPENGGUNA]").attr("disabled", true);
            ko.mapping.fromJS(res[0], material.Recordmaterial);
            material.Mode("edituser");
        });
    }
    material.saveUs = function(){
        model.Processing(true);
        var url = "<?php echo base_url('Users/update') ?>";
        ajaxPost(url, material.Recordmaterial, function (res) {
            material.back(1);
            swal({ title: "Good job!",
                text: "Updated <?= $title ?>!",
                icon: "success",
            });
            model.Processing(false);
        });
    }
    material.filtermaterial = function(){
        material.grid.ajax.reload();
    }
    material.filterreset = function(){
        material.FilterText("");
        material.grid.ajax.reload();
    }
</script>

<div class="row">
    <div class="col-md-12 col-sm-auto">
        <div class="card">

            <div class="card card card-body p-b-0" data-bind="with:material">  
                <div class="col-md-5 align-self-left">
                    <h3 class="text-themecolor"><?= $title ?></h3>
                </div>          
                <!-- Nav tabs -->
                <ul class="nav nav-tabs customtab" id="tabnavform">
                    <li class="nav-item"><a class="nav-link" href="#tabform" data-toggle="tab">Form</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#tablist" data-toggle="tab">List</a></li>
                </ul>
                <!-- End Nav tabs -->
                <div class="content tab-content" id="tabnavform-content">
                    <div class="tab-pane" id="tabform">
                        <div class="card-body p-20 animated fadeIn">
                            <div class="row p-t-23 margMin" >
                                <div class="row" data-bind="visible: material.Mode() != ''">
                                 <div class="col-md-12 align-self-left">
                                    <h3 class="text-themecolor" >FORM EDIT</h3> 
                                </div> 
                            </div>
                            <div class="row" data-bind="visible: material.Mode() == ''">
                             <div class="col-md-12 align-self-left">
                                <h3 class="text-themecolor" >FORM TAMBAH</h3> 
                            </div> 
                        </div>
                        <div class="col-md-12 margMin">
                            <div class="form-group ">
                                <button class="btn btn-sm btn-primary" data-bind="click:function(){back(1);}, visible: Mode() !=''" data-toggle="tooltip" data-placement="top" data-original-title="Kembali"><span class="glyphicon glyphicon-chevron-left" ></span><i class="fa fa-backward"></i> Kembali</button>
                                <button class="btn btn-sm btn-info" data-bind="click:save, visible: Mode() != 'edituser'" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>
                                <button class="btn btn-sm btn-info" data-bind="click:saveUs, visible: Mode() == 'edituser'" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>
                                <!-- <button class="btn btn-sm btn-danger" data-bind="click:function(){remove(Recordmaterial.IDPENGGUNA());}, visible: Mode() == 'Update'"><span class="glyphicon glyphicon-trash"></span><i class="fa fa-trash"></i> Hapus</button> -->
                            </div>
                        </div>
                    </div>
                    <div class="row p-t-23 " data-bind="with:Recordmaterial" >  
                        <div class="row" data-bind="visible: material.Mode() != 'edituser'">
                           <!--  <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">ID PENGGUNA</label>
                                    <input type="text" name="txtIDPENGGUNA" data-bind="value:IDPENGGUNA" id="" required="" class="form-control"> 
                                </div> 
                            </div> -->
                            <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">NIP</label>
                                    <input type="text" name="txtNIP" data-bind="value:NIP" id="" required="" class="form-control"> 
                                </div> 
                            </div>  
                            <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">NAMALENGKAP</label>
                                    <input type="text" name="txtNAMALENGKAP" data-bind="value:NAMALENGKAP" id="" required="" class="form-control"> 
                                </div>
                            </div> 
                            <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">ALAMAT</label>
                                    <input type="text" name="txtALAMAT" data-bind="value:ALAMAT" id="" required="" class="form-control"> 
                                </div>
                            </div> 
                            <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">NOHP</label>
                                    <input type="text" name="txtNOHP" data-bind="value:NOHP" id="" required="" class="form-control"> 
                                </div>
                            </div> 
                            <div class="col-md-6 margMin">
                                <div class="form-group ">
                                    <label class="control-label">GMAIL</label>
                                    <input type="text" name="txtGMAIL" data-bind="value:GMAIL" id="" required="" class="form-control"> 
                                </div>
                            </div> 
                            <div class="col-md-6 margMin">
                               <div class="form-group">
                                <label for="first-name-vertical">JABATAN</label>
                                <select name="txtIDJABATAN" data-bind="
                                options: selectJabatan,
                                optionsText: 'JABATAN',
                                optionsValue: 'IDJABATAN',
                                valueAllowUnset: true,
                                value:IDJABATAN" class="form-control">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 margMin">
                        <div class="form-group ">
                            <label class="control-label">KETERANGAN</label>
                            <input type="text" name="txtKETERANGAN" data-bind="value:KETERANGAN" id="" required="" class="form-control"> 
                        </div>
                    </div> 
                </div>
                <div class="row" data-bind="visible: material.Mode() == 'edituser'">
                 <div class="col-md-6 margMin">
                    <div class="form-group ">
                        <label class="control-label">ID USER</label>
                        <input type="text" name="txtIDUSER" data-bind="value:IDUSER" id="" required="" class="form-control"> 
                    </div> 
                </div>  
                <div class="col-md-6 margMin">
                    <div class="form-group ">
                        <label class="control-label">USERNAME</label>
                        <input type="text" name="txtUSERNAME" data-bind="value:USERNAME" id="" required="" class="form-control"> 
                    </div>
                </div> 
                <div class="col-md-6 margMin">
                    <div class="form-group ">
                        <label class="control-label">PASSWORD</label>
                        <input type="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" name="txtPASSWORD" data-bind="value:PASSWORD" id="" required="" class="form-control"> 
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>

<div class="tab-pane  active" id="tablist">
    <div class="card-body p-20" data-bind="with: material">

        <!-- fitur : filter list data -->
        <div class="row">
         <div class="col-md-4 margFilter">
            <fieldset class="form-group">
                <select name="" data-bind="
                options: Recordmaterial.SELECTFILTERVALUE(),
                optionsText: 'name',
                optionsValue: 'value',
                value: FilterValue"
                class="form-control" id="basicSelect">
            </select>
        </fieldset>
    </div>
    <div class="col-md-4 margFilter">
        <div class="form-group">
            <input data-bind="value: FilterText" id="" placeholder="Filter by data" class="form-control">
        </div> 
    </div>
    <div class="col-md-4 margFilter">
        <div class="form-group">
            <button data-bind="click:filterreset" class="btn btn-danger"><span class="fa fa-refresh"></span></button>
            <button data-bind="click:filtermaterial" class="btn btn-primary"><span class="fa fa-search"></span></button>
        </div>
    </div>
</div>
<!-- fitur : filter list data -->

<div class="row ">
    <div class="col-md-12 col-sm-6">
        <div class="table-responsive animated fadeIn">
            <table id="myTable" class="table table-bordered table-striped " style="text-align: center;" >
                <thead>
                    <tr> 
                        <th style="text-align: center;">KODE</th> 
                        <th style="text-align: center;">NIP</th> 
                        <th style="text-align: center;">NAMALENGKAP</th> 
                        <!-- <th style="text-align: center;">ALAMAT</th>  -->
                        <th style="text-align: center;">NOHP</th> 
                        <!-- <th style="text-align: center;">GMAIL</th>  -->
                        <th style="text-align: center;">JABATAN</th> 
                        <th style="text-align: center;">KETERANGAN</th> 
                        <th style="text-align: center;">ACTION</th>   
                    </tr>
                </thead> 
            </table>
        </div>
    </div>
</div>
</div>
</div> <!-- tablist -->
</div> <!-- tabnavform -->
</div> <!-- material -->

</div>
</div>
</div>
<script>
 $(document).ready(function () {
    model.Processing(true);  
    material.selectsJabatan();
    material.grid = $("#myTable").DataTable({
        "processing": true,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": "<?php echo base_url('Pengguna/getData') ?>",
            "type": "POST",
            "data": function(d){ 
                d['filtervalue'] = material.FilterValue();
                d['filtertext'] = material.FilterText();
                return d; 
            } ,
            "dataSrc": function (json) {
                json.recordsTotal = json.RecordsTotal;
                json.recordsFiltered = json.RecordsFiltered;

                if (json.Data)
                    return json.Data;
                else
                    return [];
            },
        },
        "searching": false,
        "columns": [      
        {"data": "IDPENGGUNA"},   
        {"data": "NIP"},   
        {"data": "NAMALENGKAP"},   
        // {"data": "ALAMAT"},   
        {"data": "NOHP"},   
        // {"data": "GMAIL"},   
        {"data": "JABATAN"},  
        {"data": "KETERANGAN"},  
        {
            "data": "IDPENGGUNA",
            "render": function( data, type, full, meta){
                return "<button class='btn btn-sm btn-info' onClick='material.selectdata(\""+data+"\")'><i class='fa fa-pencil'></i></button>&nbsp<button class='btn btn-sm btn-success' onClick='material.edituser(\""+data+"\")'><i class='mdi mdi-account-settings-variant'></i></button>&nbsp<button class='btn btn-sm btn-danger' onClick='material.remove(\""+data+"\")'><i class='fa fa-trash'></i></button> "; 
            }
        }
        ],
    });
});
</script>