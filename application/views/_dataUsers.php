<script>
    model.masterModel = {
        IDUSER: "",
        USERNAME: "",
        PASSWORD: "",
        IDPENGGUNA:"",
        NAMALENGKAP:"",
        selectPengguna:[],
        SELECTFILTERVALUE:[{name: 'USERNAME', value: 'USERNAME'},{name: 'IDUSER', value: 'IDUSER'}],
    }
    var material = {
        Recordmaterial: ko.mapping.fromJS(model.masterModel),
        Listmaterial: ko.observableArray([]),
        Mode: ko.observable(''),
        Flagh: ko.observable(''),
        FilterText: ko.observable(''),
        DataFilter: ko.observableArray(['USERNAME']),
        FilterValue: ko.observable('USERNAME'),
    }
    material.back = function(tab){
        material.Mode('');
        material.grid.ajax.reload( null, false );
        $("input[name=txtIDUSER]").attr("disabled", false);
        ko.mapping.fromJS(model.masterModel, material.Recordmaterial);
        model.activetab(tab);    
    }
    material.selectdata = function(id) {
        ajaxPost("<?php echo site_url('Users/getDataSelect') ?>", {id: id}, function (res) {
            material.back(0);
            $("input[name=txtIDUSER]").attr("disabled", true);
            var res = {
                IDPENGGUNA  :res[0]['IDPENGGUNA'],
                IDUSER      :res[0]['IDUSER'],
                NAMALENGKAP :res[0]['NAMALENGKAP'],
                PASSWORD    :res[0]['PASSWORD'],
                USERNAME    :res[0]['USERNAME'],
            };
            ko.mapping.fromJS(res, material.Recordmaterial);
            material.Mode("Update");
        });
        material.selectsPengguna();
    }
    material.save = function(){
        model.Processing(true);
        var url = "<?php echo base_url('Users/save') ?>";
        if(material.Mode() === 'Update')
            url = "<?php echo base_url('Users/update') ?>";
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
                ajaxPost("<?php echo base_url('Users/delete') ?>", {id: id}, function (res) {
                    material.back(1);
                    swal("Deleted!", "Deleted <?= $title; ?>", "success");
                });
            }
        });
    }
    material.selectsPengguna = function() {
        url = "<?php echo base_url('Users/selectPengguna') ?>",
        ajaxPost(url, material.Recordmaterial, function (res) {
            $.each(res, function(i, item) {
                var selectPengguna = res[i];
                material.Recordmaterial.selectPengguna.push(selectPengguna);
            });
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
    <div class="col-md-12">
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
                                <button class="btn btn-sm btn-primary" data-bind="click:function(){back(1);}, visible: Mode() == 'Update'" data-toggle="tooltip" data-placement="top" data-original-title="Kembali"><span class="glyphicon glyphicon-chevron-left" ></span><i class="fa fa-backward"></i> Kembali</button>
                                <button class="btn btn-sm btn-info" data-bind="click:save" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>
                                <!-- <button class="btn btn-sm btn-danger" data-bind="click:function(){remove(Recordmaterial.IDUSER());}, visible: Mode() == 'Update'"><span class="glyphicon glyphicon-trash"></span><i class="fa fa-trash"></i> Hapus</button> -->
                            </div>
                        </div>
                    </div>
                    <div class="row p-t-23 " data-bind="with:Recordmaterial">  
                    <!-- ko if : material.Mode() == ''; -->
                        <div class="col-md-12 margMin">
                           <div class="form-group">
                            <label for="first-name-vertical">NAMA</label>
                            <select name="txtIDPENGGUNA" data-bind="
                            options: selectPengguna,
                            optionsText: 'NAMALENGKAP',
                            optionsValue: 'IDPENGGUNA',
                            value:IDPENGGUNA" class="form-control">
                        </select>
                    </div>
                </div>
                <!-- /ko -->
                <!-- ko if : material.Mode() == 'Update'; -->
                <div class="col-md-12 margMin">
                    <div class="form-group ">
                        <label class="control-label">NAMA</label>
                        <input type="text" name="txtNAMALENGKAP" disabled="true" data-bind="value:NAMALENGKAP" id="" required="" class="form-control"> 
                    </div>
                </div> 
                <!-- /ko -->
                <div class="col-md-6 margMin">
                    <div class="form-group ">
                        <label class="control-label">USERNAME</label>
                        <input type="text" name="txtUSERNAME" data-bind="value:USERNAME" id="" required="" class="form-control"> 
                    </div>
                </div> 
                <div class="col-md-6 margMin">
                    <div class="form-group ">
                        <label class="control-label">PASSWORD</label>
                        <input type="password" autocomplete="new-password" name="txtPASSWORD" data-bind="value:PASSWORD, attr:{placeholder: material.Mode() == 'Update' ? 'Kosongkan jika tidak diubah' : ''}" id="" required="" class="form-control"> 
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
        <div class="col-md-12">
            <div class="table-responsive animated fadeIn">
                <table id="myTable" width="100%" class="table table-bordered table-striped "  style="text-align: center;" >
                    <thead>
                        <tr> 
                            <th style="text-align: center;">KODE</th> 
                            <th style="text-align: center;">USERNAME</th>
                            <th style="text-align: center;">NAMA</th> 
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
    material.selectsPengguna();
    material.grid = $("#myTable").DataTable({
        "processing": true,
        "serverSide": true,
        "ordering": false,
        "ajax": {
            "url": "<?php echo base_url('Users/getData') ?>",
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
        {"data": "IDUSER"},   
        {"data": "USERNAME"},   
        {"data": "NAMALENGKAP"},  
        {
            "data": "IDUSER",
            "render": function( data, type, full, meta){
                return "<button class='btn btn-sm btn-info' onClick='material.selectdata(\""+data+"\")'><i class='fa fa-pencil'></i></button> &nbsp; <button class='btn btn-sm btn-danger' onClick='material.remove(\""+data+"\")'><i class='fa fa-trash'></i></button>"; 
            }
        }
        ],
    });
});
</script>