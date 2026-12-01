
<script>
    model.masterModel = {
        IDLAPDINAS: "",
        JUDUL: "",
        DESKRIPSI: "",
        IDPENGGUNA:"",
        NAMALENGKAP: "",
        SUMBERDANA:"",
        INSERT_AT: "",
        IDPERINTAH: "",
        SELECTFILTERVALUE:[{name: 'INSERT_AT', value: 'INSERT_AT'}],
    }
    var material = {
        Recordmaterial: ko.mapping.fromJS(model.masterModel),
        Listmaterial: ko.observableArray([]),
        Mode: ko.observable(''),
        Flagh: ko.observable(''),
        FilterText: ko.observable(''),
        DataFilter: ko.observableArray(['INSERT_AT']),
        FilterValue: ko.observable('INSERT_AT'),
    }
    material.back = function(tab){
        material.Mode('');
        material.grid.ajax.reload( null, false );
        $("input[name=txtIDLAPDINAS]").attr("disabled", false);
        ko.mapping.fromJS(model.masterModel, material.Recordmaterial);
        model.activetab(tab);
    }
    material.selectdata = function(id) {
        console.log(id);
        ajaxPost("<?php echo site_url('Laporan/getDataSelect') ?>", {id: id}, function (res) {
            material.back(0);
            $("input[name=txtIDLAPDINAS]").attr("disabled", true);
            ko.mapping.fromJS(res[0], material.Recordmaterial);
            material.Mode("Update");
        });
    }
    material.cetak = function() {
        material.back(0);
        material.Mode("print");
        material.grid = $("#myTablePrint").DataTable({
            "processing": true,
            "serverSide": true,
            "bLengthChange": false,
            // "bPaginate": false,
            // "paging": false,
            "bInfo" : false,
            "ajax": {
                "url": "<?php echo base_url('Laporan/getData') ?>",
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
        // {"data": "IDPERINTAH"},   
        {"data": "IDLAPDINAS"},   
        {"data": "NAMALENGKAP"},   
        {"data": "JUDUL"},    
        {"data": "SUMBERDANA"},    
        {"data": "DESKRIPSI"},    
        {"data": "INSERT_AT"},   
        ],
    });
    }
    material.Kembali= function(){
    window.location.href='<?php echo site_url('Laporan') ?>'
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
                ajaxPost("<?php echo base_url('Laporan/delete') ?>", {id: id}, function (res) {
                    material.back(1);
                    swal("Deleted!", "Deleted <?= $title; ?>", "success");
                });
            }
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
                    <li class="nav-item"><a class="nav-link active" href="#tablist" data-toggle="tab">List</a></li>
                </ul>
                <!-- End Nav tabs -->
                <div class="content tab-content" id="tabnavform-content">
                    <div class="tab-pane" id="tabform">
                        <div class="card-body p-20 animated fadeIn">
                            <div class="row" data-bind="visible: material.Mode() === 'print'" >
                                <div class="col-md-12"> 
                                    <div class="invoice p-3 mb-3 invoice-print-area" id="printJS-form">
                                        <!-- HEADER -->
                                        <form>


                                            <!-- <div id="wrapper"> -->
                                                <style>
                                                #header {clear:both;text-align:center;}

                                            </style>
                                            <div id="header">
                                                <br>
                                                <h2><strong>LAPORAN PERJALANAN DINAS</strong></h2>
                                                <p class="no"> </p>

                                            </div>
                                            <div class="row ">
                                                <div class="col-md-12 col-sm-6">
                                                    <div class="table-responsive animated fadeIn">
                                                        <table id="myTablePrint" class="table table-bordered table-striped " style="text-align: center;" >
                                                            <thead>
                                                                <tr> 
                                                                    <!-- <th style="text-align: center;">ID SPPD</th>  -->
                                                                    <th style="text-align: center;">IDLAPORAN</th> 
                                                                    <th style="text-align: center;">PELAPOR</th> 
                                                                    <th style="text-align: center;">KEGIATAN</th> 
                                                                    <th style="text-align: center;">SUMBERDANA</th> 
                                                                    <th style="text-align: center;">HASIL</th>
                                                                    <th style="text-align: center;">DILAPORKAN PADA</th> 
                                                                </tr>
                                                            </thead> 
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>


                                        </form>
                                    </div>
                                </div>
                                <div class="row no-print">
                                    <div class="col-12">
                                        <button data-bind="click:material.Kembali" data-toggle="tooltip" data-placement="top" data-original-title="Kembali" class="btn btn-sm btn-outline-warning"><i class="fa fa-share">Kembali</i>
                                        </button>
                                        <button class="btn btn-primary invoice-print"  onclick="printJS({printable: 'printJS-form', type: 'html',style: ['@page { size: A4; margin: 10mm;} body {margin: 10;} h4 {margin:0}'],  targetStyles: ['*']});"><i class="fa fa-print"></i> Print</button>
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
                                <button data-bind="click:cetak" class="btn btn-success"><span class="fa fa-print"></span></button>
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
                                            <!-- <th style="text-align: center;">ID SPPD</th>  -->
                                            <th style="text-align: center;">IDLAPORAN</th> 
                                            <th style="text-align: center;">PELAPOR</th> 
                                            <th style="text-align: center;">KEGIATAN</th> 
                                            <th style="text-align: center;">SUMBERDANA</th> 
                                            <th style="text-align: center;">HASIL</th>   
                                            <th style="text-align: center;">LAMPIRAN</th> 
                                            <th style="text-align: center;">DILAPORKAN PADA</th> 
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
<!-- /.row -->


<script>
   $(document).ready(function () {
    model.Processing(true);  
    material.grid = $("#myTable").DataTable({
        "processing": true,
        "serverSide": true,
        "bInfo" : false,
        "ajax": {
            "url": "<?php echo base_url('Laporan/getData') ?>",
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
        // {"data": "IDPERINTAH"},   
        {"data": "IDLAPDINAS"},   
        {"data": "NAMALENGKAP"},   
        {"data": "JUDUL"},    
        {"data": "SUMBERDANA"},    
        {"data": "DESKRIPSI"},    
        {
            "data": "LAPORAN",
            "render": function( data, type, full, meta){
                return "<a href='<?php echo site_url('upload/')?>"+data+"' style='color:#184e49; text-decoration: underline;'>"+data+"</a>";
            }},    
            {"data": "INSERT_AT"},   
            ],
        });
});
</script>
<script src="<?= base_url('assets');?>/js/print.min.js"></script>
<script src="<?= base_url('assets');?>/js/print.js"></script>