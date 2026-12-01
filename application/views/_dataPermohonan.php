<!-- <script src="<?= base_url(); ?>assets/alert/sweetalert2.all.min.js"></script> -->
<script>
    model.masterModel = {
      pemohon:"<?= $session['NAMALENGKAP'];?>",
      idpemohon:"<?= $session['IDUSER'];?>",
      level:"<?= $session['LEVEL'];?>",
      IDPERMOHONAN: "",
      JUDUL: "",
      IDUSER:"",
      NAMALENGKAP:"",
      IDPENGGUNA1:"",
      IDPENGGUNA2:"",
      NAMALENGKAP1:"",
      NAMALENGKAP2:"",
      IDPEMOHON: "",
      IDPERINTAH: "",
      TUJUAN:"",
      TGL_BERANGKAT:"",
      LAPORAN:"",
      TGL_KEMBALI:"",
      NIP:"",
      NIP1:"",
      NIP2:"",
      IDPENGGUNA: "",
      UNTUK: "",
      JABATAN: "",
      NOMORSURAT: "",
      FILE:"",
      hari:"",
      JUMLAH:"",
      IDDANA:"",
      DITINDAKLANJUT_OLEH:"",
      SUMBERDANA:"",
      DESKRIPSI:"",
      PEMOHON1:"",
      STATUS:"", 
      PESERTA_1: "",
      PESERTA_2: "",
      INSERT_PADA: "",
      JUMLAHPESERTA:"",
      INSERTED_AT:"",
      selectDana:[],
      selectPengguna:[],
      selectPenggunaN:[],
      SELECTFILTERVALUE:[{name: 'JUDUL', value: 'JUDUL'},{name: 'PEMOHON', value: 'NAMALENGKAP'},{name: 'STATUS', value: 'STATUS'},{name: 'TGL DIAJUKAN', value: 'INSERTED_AT'}]
  }
  var material = {
    Recordmaterial: ko.mapping.fromJS(model.masterModel),
    Listmaterial: ko.observableArray([]),
    Mode: ko.observable(''),
    Flagh: ko.observable(''),
    FilterText: ko.observable(''),
    DataFilter: ko.observableArray(['JUDUL']),
    FilterValue: ko.observable('JUDUL'),
    fileData : ko.observable({
        dataURL: ko.observable(),
    }),
    FileUrl : ko.observable(''),
}
material.urlFileUrl= ko.computed(function(){
    if (material.Recordmaterial.FILE()!= "")
        return "<?php echo site_url('upload/') ?>" +material.Recordmaterial.FILE();
},material);

material.back = function(tab){
    material.Mode('');
    material.grid.ajax.reload( null, false );
    $("input[name=txtIDPERMOHONAN]").attr("disabled", false);
    ko.mapping.fromJS(model.masterModel, material.Recordmaterial);
    model.activetab(tab);    
}
material.Kembali= function(){
    window.location.href='<?php echo site_url('Permohonan') ?>'
}
material.print= function(){
 window.open('<?php echo site_url('Permohonan/cetak')?>');
}
material.selectdata = function(id) {
    ajaxPost("<?php echo site_url('Permohonan/getDataSelect') ?>", {id: id}, function (res) {
        material.back(0);
        material.selectsPengguna();
        material.selectsPenggunaN();
        $("input[name=txtIDPERMOHONAN]").attr("disabled", true);
        ko.mapping.fromJS(res[0], material.Recordmaterial);
        material.Mode("Update");
    });
}
material.saveLaporan = function(){
    model.Processing(true);
    var url = "<?php echo base_url('Permohonan/saveLaporan') ?>";
    
    var val = material.Recordmaterial;
    // Setup Initial Form Data for upload
    var data = ko.mapping.toJS(material.Recordmaterial);
    var formData = new FormData();
    


    formData.append("IDLAPDINAS", data.IDLAPDINAS);
    formData.append("DESKRIPSI", data.DESKRIPSI);
    formData.append("idpemohon", data.idpemohon);
    formData.append("IDPERMOHONAN", data.IDPERMOHONAN);
    formData.append("INSERT_AT", data.INSERT_AT);

    // upload img
    var file = material.fileData().dataURL();
    if (file != "") {
        formData.append("userfile", material.fileData().file());
    }


    ajaxPost(url, formData, function (res) {

        material.back(1);
        swal({ title: "Good job!",
            text: "Added new LAPORAN!",
            icon: "success",
        });

        model.Processing(false);
    });
}

material.save = function(){
    model.Processing(true);
    var url = "<?php echo base_url('Permohonan/save') ?>";
    if(material.Mode() === 'Update')
        url = "<?php echo base_url('Permohonan/update') ?>";



    var val = material.Recordmaterial;
    // Setup Initial Form Data for upload
    var data = ko.mapping.toJS(material.Recordmaterial);
    var formData = new FormData();
    


    formData.append("IDPERMOHONAN", data.IDPERMOHONAN);
    formData.append("JUDUL", data.JUDUL);
    formData.append("TUJUAN", data.TUJUAN);
    formData.append("TGL_BERANGKAT", data.TGL_BERANGKAT);
    formData.append("TGL_KEMBALI", data.TGL_KEMBALI);
    formData.append("idpemohon", data.idpemohon);

    // upload img
    var file = material.fileData().dataURL();
    if (file != "") {
        formData.append("userfile", material.fileData().file());
    }


    ajaxPost(url, formData, function (res) {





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
                    text: "Data Field Nama Sama!",
                    icon: "warning",
                });
            }
            model.Processing(false);
        });
}
material.alertInfo = function () {
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "100",
        "hideDuration": "1000",
        "timeOut": "3200",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "show",
        "hideMethod": "hide"
    };
    toastr.info("Terima kasih, Pendaftaran Telah diterima.");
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
            ajaxPost("<?php echo base_url('Permohonan/delete') ?>", {id: id}, function (res) {
                material.back(1);
                swal("Deleted!", "Deleted <?= $title; ?>", "success");
            });
        }
    });
}
material.buat = function(id) {
    ajaxPost("<?php echo site_url('Permohonan/getDataSelect') ?>", {id: id}, function (res) {
        material.back(0);
        material.selectsDana();
        material.selectsPengguna();
        material.selectsPenggunaN();
        $("input[name=txtIDPERMOHONAN]").attr("disabled", true);
        ko.mapping.fromJS(res[0], material.Recordmaterial);
        material.Mode("buat");
    });
}
material.laporan = function(id) {
    ajaxPost("<?php echo site_url('Permohonan/getDataSelect') ?>", {id: id}, function (res) {
        material.back(0);
        $("input[name=txtIDLAPDINAS]").attr("disabled", true);
        ko.mapping.fromJS(res[0], material.Recordmaterial);
        material.Mode("laporan");
    });
}
material.savePerintah = function(){
    model.Processing(true);
    var url = "<?php echo base_url('Permohonan/savePerintah') ?>";
    ajaxPost(url, material.Recordmaterial, function (res) {

        material.back(1);
        swal({ title: "Good job!",
            text: "Added new <?= $title ?>!",
            icon: "success",
        });
        model.Processing(false);
    });
}

material.setuju = function(id){
    model.Processing(true);
    ajaxPost("<?php echo site_url('Permohonan/setuju') ?>", {id: id}, function (res) {
        console.log(res.result);
                if (res == true) {// statement
                    material.back(1);
                    swal({ title: "Good job!",
                        text: "Setuju <?= $title ?>!",
                        icon: "success",
                    });
                } else {
                    swal({ title: "Warning!",
                        text: "error!",
                        icon: "warning",
                    });
                }
                model.Processing(false);
            });
}
material.tolak = function(id){
    model.Processing(true);
    ajaxPost("<?php echo site_url('Permohonan/tolak') ?>", {id: id}, function (res) {
        console.log(res.result);
                if (res == true) {// statement
                    material.back(1);
                    swal({ title: "Good job!",
                        text: "Tolak <?= $title ?>!",
                        icon: "success",
                    });
                } else {
                    swal({ title: "Warning!",
                        text: "error!",
                        icon: "warning",
                    });
                }
                model.Processing(false);
            });
}
material.selectsDana = function() {
    url = "<?php echo base_url('Permohonan/selectDana') ?>",
    ajaxPost(url, material.Recordmaterial, function (res) {
        $.each(res, function(i, item) {
            var selectDana = res[i];
            material.Recordmaterial.selectDana.push(selectDana);
        });
    });
}
material.selectsPengguna = function() {
    url = "<?php echo base_url('Permohonan/selectPengguna') ?>",
    ajaxPost(url, material.Recordmaterial, function (res) {
        $.each(res, function(i, item) {
            var selectPengguna = res[i];
            material.Recordmaterial.selectPengguna.push(selectPengguna);
        });
    });
}

material.selectsPenggunaN = function() {
    url = "<?php echo base_url('Permohonan/selectPenggunaN') ?>",
    ajaxPost(url, material.Recordmaterial, function (res) {
        $.each(res, function(i, item) {
            var selectPenggunaN = res[i];
            material.Recordmaterial.selectPenggunaN.push(selectPenggunaN);
        });
    });
}
material.cetak = function(id) {
    ajaxPost("<?php echo site_url('Permohonan/getDataPrint') ?>", {id: id}, function (res) {
        material.back(0);
        console.log(res);
        $("input[name=txtIDPERMOHONAN]").attr("disabled", true);
        ko.mapping.fromJS(res['data'], material.Recordmaterial);
        material.Recordmaterial.hari(res['hari']);
        material.Mode("print");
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
<!-- ko if : material.Mode()=="print"-->
<link href="<?= base_url();?>assets/css/cetak.css" rel="stylesheet">
<!-- /ko -->
<!-- ko if : material.Mode()!="print"-->
<!-- <link href="<?= base_url();?>assets/css/cetak.css" rel="stylesheet"> -->
<!-- /ko -->
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card card card-body p-b-0" data-bind="with:material">  
                <div class="col-md-5 align-self-left">
                    <h3 class="text-themecolor"><?= $title ?></h3>
                </div>          
                <!-- Nav tabs -->
                <ul class="nav nav-tabs customtab" id="tabnavform">
                 <!-- ko if : material.Recordmaterial.level() != 'PETUGAS' -->
                 <li class="nav-item"><a class="nav-link" href="#tabform" data-toggle="tab">Form</a></li>
                 <!-- /ko -->
                 <li class="nav-item"><a class="nav-link active" href="#tablist" data-toggle="tab">List</a></li>
             </ul>
             <!-- End Nav tabs -->
             <div class="content tab-content" id="tabnavform-content">

                 <div class="tab-pane" id="tabform">
                    <div class="card-body p-20 animated fadeIn">
                        <div class="row p-t-23 margMin" >
                         <div class="row" data-bind="visible: material.Mode() == 'Update'">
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
                            <button class="btn btn-sm btn-primary" data-bind="click:function(){back(1);}, visible: material.Mode()!='print' && Mode()!=''" data-toggle="tooltip" data-placement="top" data-original-title="Kembali"><span class="glyphicon glyphicon-chevron-left" ></span><i class="fa fa-backward"></i> Kembali</button>
                            <!-- save form update -->
                            <button class="btn btn-sm btn-info" data-bind="click:save, visible: material.Mode()=='' || Mode()=='Update'" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>
                            <!-- save create sppd -->
                            <button class="btn btn-sm btn-info" data-bind="click:savePerintah, visible: Mode() == 'buat'" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>
                            <!-- save isi laporan -->
                            <button class="btn btn-sm btn-info" data-bind="click:saveLaporan, visible: Mode() == 'laporan'" data-toggle="tooltip" data-placement="top" data-original-title="simpan" ><span class="glyphicon glyphicon-floppy-disk"></span> <span data-bind="data-original-title:Mode"><i class="fa fa-save"></i> Simpan</span></button>

                        </div>
                    </div>
                </div>
                <div class="row p-t-23 " data-bind="with:Recordmaterial" >  


                    <div class="row" data-bind="visible: material.Mode() === '' || material.Mode() === 'Update'">
                       <div class="col-lg-12 col-md-12 col-sm-12 margMin">
                        <div class="form-group">
                            <label for="first-name-vertical">PEMOHON</label>
                            <input type="text" name="txtnama" data-bind="value:pemohon" class="form-control" disabled="true"></input> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
                        <div class="form-group ">
                            <label class="control-label">KEGIATAN</label>
                            <input type="text" name="txtJUDUL" data-bind="value:JUDUL" id="" required="" class="form-control"> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
                        <div class="form-group ">
                            <label class="control-label">TEMPAT TUJUAN</label>
                            <input type="text" name="txtTUJUAN" data-bind="value:TUJUAN" id="" required="" class="form-control"> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
                        <div class="form-group ">
                            <label class="control-label">TGL BERANGKAT</label>
                            <input type="date" name="txtTGL_BERANGKAT" data-bind="value:TGL_BERANGKAT" placeholder="dd/mm/yyyy" id="" required="" class="form-control"> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
                        <div class="form-group ">
                            <label class="control-label">TGL KEMBALI</label>
                            <input type="date" name="txtTGL_KEMBALI" data-bind="value:TGL_KEMBALI" placeholder="dd/mm/yyyy" id="" required="" class="form-control"> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
                        <div class="form-group ">
                            <label class="control-label">SURAT UNDANGAN</label>
                            <input type="file" name="txtFILE" data-bind="fileInput: material.fileData"  id="" required="" class="form-control"> 
                        </div>
                    </div> 
                    <div class="col-lg-6 col-md-6 col-sm-12" data-bind="visible: material.Mode() == 'Update'">
                        <div class="form-group">
                            <iframe data-bind="attr:{src:material.urlFileUrl()}"></iframe>
                        </div>
                    </div> 
                </div> 


                <div class="row" data-bind="visible: material.Mode() === 'buat'">
                    <div class="col-md-6 margMin">
                        <div class="form-group ">
                            <label class="control-label">KODE PERMOHONAN</label>
                            <input type="text" name="txtIDPERMOHONAN" data-bind="value:IDPERMOHONAN" id="" required="" class="form-control" disabled="true"> 
                        </div>
                    </div> 
                    <div class="col-md-6 margMin">
                        <div class="form-group ">
                            <label class="control-label">NOMORSURAT</label>
                            <input type="text" name="txtNOMORSURAT" data-bind="value:NOMORSURAT" id="" required="" class="form-control"> 
                        </div>
                    </div>  
                    <div class="col-md-6 margMin">
                       <div class="form-group">
                        <label for="first-name-vertical">SUMBER DANA</label>
                        <select name="txtSUMBERDANA" data-bind="
                        options: selectDana,
                        optionsText: 'SUMBERDANA',
                        optionsValue: 'IDDANA',
                        value:IDDANA" class="form-control">
                    </select>
                </div>
            </div>
            <div class="col-md-6 margMin">
                <div class="form-group ">
                    <label class="control-label">JUMLAH</label>
                    <input type="text" name="rupiah" data-bind="value:JUMLAH" id="rupiah" required="" class="form-control" placeholder="Masukkan jumlah biaya"> 
                </div>
            </div> 
            <div class="col-md-6 margMin">
                <label class="control-label">Tambah Peserta</label> <br>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" data-bind="checked:JUMLAHPESERTA" value="1" 
                  type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                  <label class="form-check-label" for="flexRadioDefault1">
                     1 Peserta
                 </label>
             </div>
             <div class="form-check form-check-inline">
              <input class="form-check-input"  data-bind="checked:JUMLAHPESERTA" value="2"  type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
              <label class="form-check-label" for="flexRadioDefault2">
                 2 Peserta
             </label>
         </div>
     </div> <br>
     <div class="col-md-6 margMin">
     </div>
     <!-- ko if : material.Recordmaterial.JUMLAHPESERTA() == '1' -->
     <div class="col-md-6 margMin">
       <div class="form-group">
        <label for="first-name-vertical">PESERTA 1</label>
        <select name="txtIPESERTA1" data-bind="
        options: selectPengguna,
        optionsText: 'NAMALENGKAP1',
        optionsValue: 'IDPENGGUNA1',
        value:IDPENGGUNA1" class="form-control">
    </select>
</div>
</div>
<!-- /ko -->
<!-- ko if : material.Recordmaterial.JUMLAHPESERTA() == '2' -->
<div class="col-md-6 margMin">
    <div class="form-group">
     <label for="first-name-vertical">PESERTA 1</label>
     <select name="txtIPESERTA1" data-bind="options: selectPengguna,optionsText: 'NAMALENGKAP1',optionsValue:'IDPENGGUNA1',value:IDPENGGUNA1" class="form-control">
     </select>
 </div>
</div>
<div class="col-md-6 margMin">
   <div class="form-group">
      <label for="first-name-vertical">PESERTA 2</label>
      <select name="txtIPESERTA2" data-bind="
      options: selectPenggunaN,
      optionsText: 'NAMALENGKAP2',
      optionsValue: 'IDPENGGUNA2',
      value:IDPENGGUNA2" class="form-control">
  </select>
</div>
</div>
<!-- /ko -->
</div>

<div class="row" data-bind="visible: material.Mode() === 'laporan'">
    <div class="col-md-6 margMin">
        <div class="form-group ">
            <label class="control-label">KODE SURAT</label>
            <input type="text" name="txtIDPERMOHONAN" data-bind="value:IDPERMOHONAN" id="" required="" class="form-control" readonly="">
        </div>
    </div> 
    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
        <div class="form-group">
            <label for="first-name-vertical">PELAPOR</label>
            <input type="text" name="txtnama" data-bind="value:pemohon" class="form-control" disabled="true"></input> 
        </div>
    </div> 
    <div class="col-md-12 margMin">
        <div class="form-group ">
            <label class="control-label">HASIL KEGATAN</label>
            <textarea type="text" name="txtDESKRIPSI" data-bind="value:DESKRIPSI" id="" required="" rows="5" class="form-control"> </textarea>
        </div>
    </div> 
    <div class="col-lg-6 col-md-6 col-sm-12 margMin">
        <div class="form-group ">
            <label class="control-label">LAMPIRAN</label>
            <input type="file" name="txtLAPORAN" data-bind="fileInput: material.fileData"  id="" required="" class="form-control"> 
        </div>
    </div> 
</div>

<div class="row" data-bind="visible: material.Mode() === 'print'" >
    <div class="col-md-12"> 
        <div class="invoice p-3 mb-3 invoice-print-area" id="printJS-form">
            <!-- HEADER -->
            <form>
              <style>
              h2,h1,h3{ padding:0;margin:0;}
              h1 {font-size:22px;font-weight:bold}
              h2 {font-size:22px;font-weight:normal}
              #wrapper {
                width:780px;
                margin:0 auto;
                font-size:15px;
            }
            #ol {margin:0}
            #logo {
                width:95px;
                float:left; 
                margin-bottom:8px;
            }
            hr{border-bottom: 5px double #000;clear:both; margin-top: 0px !important;}
            #cop {
                float:left;width:600px;text-align:center;
            }
            #header {clear:both;text-align:center;}
            td{vertical-align: baseline ;}
            p.no{margin-top: 2px;margin-bottom: : 20px;}
            p.ttd{text-align: center;}
            td.nm{text-align: center;}
            td.ds{text-align: justify;}
            td.gb{vertical-align: inherit !important;}
            td.jd{text-align: center;font-weight: bold;padding-top: 10px !important;padding-bottom: 10px!important;letter-spacing: 1px}
            #garis1{border-top:double 5px #000000;border-bottom:1px solid #000}
            #garis2 {border-bottom:1px solid #000}
            #garis3{border-bottom:3px solid #000}
            #g4{border-right:1px solid #000}
            #table {
                font-family: Verdana, Arial, Helvetica, sans-serif; 
                font-size: 10pt;
                border-width: 1px;
                border-style: solid;
                border-color: #000;
                border-collapse: collapse;
                margin: 10px 0px;
            }
            #table2 {
                font-family: Verdana, Arial, Helvetica, sans-serif; 
                font-size: 10pt;
                border-collapse: collapse;
                margin: 10px 0px;
            }
            #table td{
                padding: 0.4em;
                border-right:1px solid #000;
            }

            .style1 {font-size: 20px; margin-top:0px;
            }
            .style2 {   font-size: 21px; margin-top:0px;
            }
            .style3 {   font-size: 21px; margin-top:0px; letter-spacing: 3px;
            }
            @media print {
        .pagebreak {
            page-break-after: always;
        }
    }
        </style>

        <!-- <div id="wrapper"> -->
           <table id='table2' width=100%>
        <tr>
            <td class="gb" width="20%"><img src="<?= base_url();?>assets/images/logo.jpg" width="95" height="95"></td>
            <td width="80%"> 
                <div id="cop">
                    <!-- <h2 class="style1">PEMERINTAH PROVINSI JAWA TIMUR<br>DINAS PENDIDIKAN</h2> -->
                    <h1 class="style2">SEKOLAH MENENGAH KEJURUAN NEGERI 1 JENANGAN</h1>
                    Jl. Niken Gandini No. 98, Jenangan Ponorogo Telp/Fax (0352) 481236, <br>
                    E-mail : smknjenpo@yahoo.com <br>
                    <h1 class="style3">PONOROGO</h1>
                </div> 
            </td>
        </tr>
    </table>
    <hr>

        <div id="header">
            <br>
            <h2><strong>SURAT PERINTAH PERJALANAN DINAS</strong></h2>
            <p class="no" data-bind="text:NOMORSURAT"> </p>

        </div>


        <table id='table' width=100%>
            <tr id='garis1'><td class="nm">1.</td>
                <td width=50% id='g4'>Pejabat yang memberi perintah     </td>
                <td >SUJONO, M.Pd </td>
            </tr>
            <tr id='garis3'><td class="nm">2.</td>
                <td id='g4'> Nama / NIP Pegawai yang diperintah         </td>
                <td data-bind="text:PEMOHON1">SEZHA YULIFA / 009654332</td>
            </tr>
            <tr>
                <td class="nm">3.</td>
                <td id='g4'>a. Pangkat dan Golongan menurut PP No. 6 Tahun 1997 </td>
                <td>Golongan II</td>
            </tr>
            <tr>
                <td></td>
                <td id='g4'>b. Jabatan                              </td>
                <td data-bind="text:JABATAN">WAKA KESISWAAN</td>
            </tr>
            <tr  id='garis3'>
                <td></td>
                <td id='g4'>c. Tingkat menurut peraturan perjalanan </td>
                <td>- </td>
            </tr>
            <tr  id='garis2'>
                <td class="nm">4. </td>
                <td id='g4'>Maksud Perjalan Dinas                       </td>
                <td data-bind="text:JUDUL">Workshop pendidikan</td>
            </tr>
            <tr id='garis2'>
                <td class="nm">5. </td>
                <td id='g4'>Alat Angkutan Yang di Pergunakan            </td>
                <td>Mobil</td>
            </tr>
            <tr>
                <td class="nm">6. </td>
                <td id='g4'>a. Tempat Berangkat                                     </td>
                <td>Ponorogo</td>
            </tr>
            <tr  id='garis2'>
                <td></td>
                <td id='g4'>b. Tempat Tujuan            </td>
                <td data-bind="text:TUJUAN"> Surabaya</td>
            </tr>
            <tr>
                <td class="nm">7. </td>
                <td id='g4'>a. Lama Perjalanan Dinas                                </td>
                <td data-bind="text:hari">2 hari</td>
            </tr>
            <tr>
                <td></td>
                <td id='g4'>b. Tanggal Berangkat                    </td>
                <td data-bind="text:TGL_BERANGKAT">21 Januari </td>
            </tr>
            <tr id='garis2'>
                <td></td>
                <td id='g4'>c. Tanggal Kembali          </td>
                <td data-bind="text:TGL_KEMBALI">23 Januari</td>
            </tr>
            <tr>
                <td class="nm">8. </td>
                <td id='g4'>Pengikut                               </td>
                <td data-bind="text:PESERTA_1">-</td>
            </tr>
            <tr id='garis2'>
                <td></td>
                <td id='g4'>       </td>
                <td data-bind="text:PESERTA_2">-</td>
            </tr>
            <tr>
                <td class="nm">9. </td>
                <td id='g4'>Pembina Angaran                                         </td>
                <td>Dra. SRI WAHYUNI</td>
            </tr>
            <tr>
                <td></td>
                <td id='g4'>a. Instansi                             </td>
                <td>SMKN 1 JENANGAN </td>
            </tr>
            <tr id='garis2'>
                <td></td>
                <td id='g4'>b. Mata Anggaran            </td>
                <td data-bind="text:SUMBERDANA">- </td>
            </tr>
            <tr id='garis2'>
                <td class="nm">10.</td>
                <td id='g4'>Keterangan Lain-Lain                        </td>
                <td>-</td>
            </tr>
        </table>        

        <div style="width:300px;float:right;margin-top:15px;">
            <table style="width:300px;float:right;">
                <tr>
                    <td>Dikeluarkan di  </td>
                    <td> : </td>
                    <td>Ponorogo</td>
                </tr>
                <tr>
                    <td>Pada Tanggal    </td>
                    <td> : </td>
                    <td data-bind="text:INSERT_PADA">27 maret 2022</td>
                </tr>
            </table> <br>


            <div style="font-weight:bold"><p class="ttd" " style="margin-top: 50px;">KEPALA SMKN 1 JENANGAN PONOROGO<br>
            </p>
            <p>&nbsp;</p>
            <p class="ttd" "><u>SUJONO, M.Pd</u><br>
                Pembina Utama Madya<br />
            NIP. 19680307 199601 1 002</p>
        </div><br><br><br><br>
    </div>


    <table id='table2' width=100%>
        <tr>
            <td class="gb" width="20%"><img src="<?= base_url();?>assets/images/logo.jpg" width="95" height="95"></td>
            <td width="80%"> 
                <div id="cop">
                    <!-- <h2 class="style1">PEMERINTAH PROVINSI JAWA TIMUR<br>DINAS PENDIDIKAN</h2> -->
                    <h1 class="style2">SEKOLAH MENENGAH KEJURUAN NEGERI 1 JENANGAN</h1>
                    Jl. Niken Gandini No. 98, Jenangan Ponorogo Telp/Fax (0352) 481236, <br>
                    E-mail : smknjenpo@yahoo.com <br>
                    <h1 class="style3">PONOROGO</h1>
                </div> 
            </td>
        </tr>
    </table>
    <hr>

    <div id="header">
        <br>
        <h2><strong>SURAT PERINTAH TUGAS</strong></h2>
        <p class="no" data-bind="text:NOMORSURAT"> </p><br>

    </div>
    <table id='table2' width=100%>
        <tr>
            <td width="15%"> DASAR</td>
            <td width="2%"> : </td>
            <td width="3%"> 1. </td>
            <td class="ds" width="80%">Peraturan Daerah Provinsi Jawa Timur Nomor 11 Tahun 20018 tentang Anggaran Pendapatan dan Belanja Daerah Provinsi Jawa Timur Tahun Anggaran 2019 Tanggal 28 Desember 2018 </td>
        </tr>
        <tr>
            <td width="15%"> </td>
            <td width="2%"> </td>
            <td width="3%"> 2. </td>
            <td class="ds" width="80%">Peraturan Gubernur Jawa Timur No.92 Tahun 2018 tentang Pedoman Kerja dan Pelaksanaan Tugas Pemerintah Provinsi JAWA Timur Anggaran 2018 Tanggal 21 September 2018</td>
        </tr>
        <tr>
            <td width="15%"> </td>
            <td width="2%"> </td>
            <td width="3%"> 3. </td>
            <td class="ds" width="80%">Dokumen Pelaksanaan Anggaran (DPA) (SKPD) Tahun Anggaran 2019 Badan Pengelola Keuangan dan Aset Daerah Provinsi Jawa Timur Nomor : 903/11/246/203.2/2018 Tanggal 31 Desember 2018</td>
        </tr>
        <tr>
            <td width="15%"> </td>
            <td width="2%"> </td>
            <td width="3%"> 4. </td>
            <td class="ds" width="80%">Dokumen Pelaksanaan Anggaran (DPA) (SKPD) Tahun Anggaran 2019 Badan Pengelola Keuangan dan Aset Daerah Provinsi Jawa Timur Nomor : 903/11/246/203.2/2018 Tanggal 31 Desember 2018</td>
        </tr>
    </table> <br>
    <h1 style="font-weight: bold;text-align: center; font-size: 19px;letter-spacing: 1px;"><u>MEMERINTAHKAN</u></h1>
    <table id='table2' width=17%>
        <tr>
            <td width="15%"> KEPADA</td>
            <td width="2%">: </td>
        </tr>
    </table>

    <table id='table' width=100%>
        <tr id='garis1'>
            <td class="jd" width="5%">NO</td>
            <td class="jd" width="23.75%">NAMA</td>
            <td class="jd" width="23.75%">NIP</td>
            <td class="jd" width="23.75%">JABATAN</td>
        </tr>
        <tr id='garis2'>
            <td class="nm">1.</td>
            <td class="nm" data-bind="text:NAMALENGKAP">NUR LAILY</td>
            <td class="nm" data-bind="text:NIP">-</td>
            <td class="nm" data-bind="text:JABATAN">FUNGSI AKUNTANSI</td>
        </tr>
    </table> 
    <table id='table2' width=100%>
        <tr>
            <td width="15%"> Untuk</td>
            <td width="2%"> : </td>
            <td width="3%"> </td>
            <td class="ds" width="80%" data-bind="text:UNTUK"></td>
        </tr>
    </table>   

    <div style="width:300px;float:right;margin-top:15px;">
        <table style="width:300px;float:right;">
            <tr>
                <td>Dikeluarkan di  </td>
                <td> : </td>
                <td>PONOROGO</td>
            </tr>
            <tr>
                <td>Pada Tanggal    </td>
                <td> : </td>
                <td data-bind="text:INSERT_PADA">27 maret 2022</td>
            </tr>
        </table> <br>


        <div style="font-weight:bold"><p class="ttd" " style="margin-top: 50px;">KEPALA SMKN 1 JENANGAN PONOROGO<br>
        </p>
        <p>&nbsp;</p>
        <p class="ttd" "><u>SUJONO, M.Pd</u><br>
            Pembina Utama Madya<br />
        NIP. 19680307 199601 1 002</p>
    </div>
</div> 

 <table id='table2' width=100%>
    <tr>
        <td width="15%"> <img src="<?= base_url();?>assets/images/logo.jpg" width="95" height="95"></td>
        <td width="80%"> 
            <div id="cop">
                <h2 class="style1">PEMERINTAH PROVINSI JAWA TIMUR<br>DINAS PENDIDIKAN</h2>
                <h1 class="style2">SEKOLAH MENENGAH KEJURUAN NEGERI 1 JENANGAN</h1>
                Jl. Niken Gandini No. 98, Jenangan Ponorogo Telp/Fax (0352) 481236, <br>
                E-mail : smknjenpo@yahoo.com <br>
                <h1 class="style3">PONOROGO</h1>
            </div> 
        </td>
    </tr>
</table>
    <hr>


<div id="header">
    <br>
    <h2><strong>LAPORAN PERJALANAN DINAS</strong></h2>

</div>
<table id='table' width=100%>
    <tr id='garis2' style="height: 90px;">
        <td width="3%"> 1.</td>
        <td width="48%"> DASAR(No dan Tanggal Surat Tugas) </td>
        <td width="1%">: </td>
        <td width="48%"> No. <p> Tgl. </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
        <td width="3%"> 2.</td>
        <td width="48%">MAKSUD TUJUAN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
          <td width="3%"> 3.</td>
        <td width="48%">WAKTU PELAKSANAAN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
         <td width="3%"> 4.</td>
        <td width="48%">NAMA PETUGAS YANG BERANGKAT </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
         <td width="3%"> 5.</td>
        <td width="48%">DAERAH/TUJUAN YANG DIKUNJUNGI </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
     <tr id='garis2' style="height: 60px;">
         <td width="3%"> 6.</td>
        <td width="48%">HADIR DALAM PERTEMUAN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
     <tr id='garis2' style="height: 60px;">
         <td width="3%"> 7.</td>
        <td width="48%">PETUNJUK/ARAHAN YANG DIBERIKAN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
         <td width="3%"> 8.</td>
        <td width="48%">MASALAH/TEMUAN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
    <tr id='garis2' style="height: 60px;">
         <td width="3%"> 9.</td>
        <td width="48%">SARAN/TINDAK LANJUT </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
     <tr style="height: 60px;">
         <td width="3%"> 10.</td>
        <td width="48%">LAIN-LAIN </td>
        <td width="1%">: </td>
        <td width="48%"> </td>
    </tr>
</table>

<div style="width:300px;float:right;margin-top:15px;">
    <table style="width:300px;float:right;">
        <tr>
            <td>Dikeluarkan di  </td>
            <td> : </td>
            <td>PONOROGO</td>
        </tr>
        <tr>
            <td>Pada Tanggal    </td>
            <td> : </td>
            <td data-bind="text:INSERT_PADA">27 maret 2022</td>
        </tr>
    </table> <br>


    <div style="font-weight:bold"><p class="ttd" " style="margin-top: 50px;">KEPALA SMKN 1 JENANGAN PONOROGO<br>
    </p>
    <p>&nbsp;</p>
    <p class="ttd" "><u>SUJONO, M.Pd</u><br>
        Pembina Utama Madya<br />
    NIP. 19680307 199601 1 002</p>
</div>
</div>
<!-- </div> -->
<!-- this row will not appear when printing -->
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
                        <th style="text-align: center;">ID</th> 
                        <th style="text-align: center;">KEGIATAN</th>
                        <th style="text-align: center;">PEMOHON</th>
                        <th style="text-align: center;">STATUS</th> 
                        <th style="text-align: center;">UNDANGAN</th>
                        <th style="text-align: center;">DITINDAKLANJUT OLEH</th>
                        <th style="text-align: center;">DIAJUKAN PADA</th>
                        <th style="text-align: center;"></th>   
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
    material.selectsDana();
    material.selectsPengguna();
    material.selectsPenggunaN();
    material.grid = $("#myTable").DataTable({
        "processing": true,
        "serverSide": true,
        "ordering": true,    
        "ajax": {
            "url": "<?php echo base_url('Permohonan/getData') ?>",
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
        {"data": "IDPERMOHONAN"},   
        {"data": "JUDUL"},   
        {"data": "NAMALENGKAP"},  
        {
            "data": "STATUS",
            "render": function( data, type, full, meta){
                if (material.Recordmaterial.level()=='ADMIN'){
                    if(data === "Diajukan"){
                        return "<span class='badge badge-warning'>Diajukan</span>";
                    }
                    if(data === "Disetujui"){
                        return "<span class='badge badge-success'>Disetujui</span>";
                    }
                    if(data === "Dilaksanakan"){
                        return "<span class='badge badge-primary'>Dilaksanakan</span> <small>Pemohon belum laporan</small>";
                    }
                    if(data === "Selesai"){
                        return "<span class='badge badge-secondary'>Selesai</span>";
                    }
                    if(data === "Ditolak"){
                        return "<span class='badge badge-danger'>Ditolak</span>";
                    }
                    return "-";
                }
                if (material.Recordmaterial.level()=='PETUGAS'){
                    if(data === "Diajukan"){
                        return "<span class='badge badge-warning'>Diajukan</span><small>Belum di Beri Tindakan</small>";
                    }
                    if(data === "Disetujui"){
                        return "<span class='badge badge-success'>Disetujui</span><br><small>SPPD Belum di Buat</small>";
                    }
                    if(data === "Dilaksanakan"){
                        return "<span class='badge badge-primary'>Dilaksanakan</span> <small>Pemohon belum laporan</small>";
                    }
                    if(data === "Selesai"){
                        return "<span class='badge badge-secondary'>Selesai</span>";
                    }
                    if(data === "Ditolak"){
                        return "<span class='badge badge-danger'>Ditolak</span>";
                    }
                    return "-";
                }
                if (material.Recordmaterial.level()=='PEMOHON'){
                    if(data === "Diajukan"){
                        return "<span class='badge badge-warning'>Diajukan</span><br><small>Menunggu ACC</small>";
                    }
                    if(data === "Disetujui"){
                        return "<span class='badge badge-success'>Disetujui</span><small>Menunggu SPPD</small>";
                    }
                    if(data === "Dilaksanakan"){
                        return "<span class='badge badge-primary'>Dilaksanakan</span><br><small>SPPD sudah terbit</small>";
                    }
                    if(data === "Selesai"){
                        return "<span class='badge badge-secondary'>Selesai</span>";
                    }
                    if(data === "Ditolak"){
                        return "<span class='badge badge-danger'>Ditolak</span>";
                    }
                    return "-";
                }
            }
        },  
        {
            "data": "FILE",
            "render": function( data, type, full, meta){
                return "<a href='<?php echo site_url('upload/')?>"+data+"' style='color:#184e49; text-decoration: underline;'>"+data+"</a>";
            }
        },  
        {"data": "DITINDAKLANJUT_OLEH",
        "render": function( data, type, full, meta){
            if (data == null) {
                return "-";
            } else {
                return data;
            }
        }
    }, 
    {"data": "INSERTED_AT"}, 
    {
        className: "tes", 
        "data": "IDPERMOHONAN",
        "render": function( data, type, full, meta){
            if (material.Recordmaterial.level()=='ADMIN'){
                if (full.STATUS == 'Diajukan') {
                    return"<button class='btn btn-sm btn-success' onClick='material.setuju(\""+data+"\")'><i class='fa fa-check'></i></button> &nbsp; <button class='btn btn-sm btn-warning' onClick='material.tolak(\""+data+"\")'><i class='fa fa-times'></i></button> &nbsp;<button class='btn btn-sm btn-info' data-original-title='edit' onClick='material.selectdata(\""+data+"\")'><i class='fa fa-edit'> </i></button> &nbsp; <button class='btn btn-sm btn-danger' onClick='material.remove(\""+data+"\")'><i class='fa fa-trash'></i></button> &nbsp;"; 
                }else if (full.STATUS == "Disetujui") {
                   return "<button class='btn btn-sm btn-info' onClick='material.selectdata(\""+data+"\")'><i class='fa fa-edit'> </i></button> &nbsp; <button class='btn btn-sm btn-danger' onClick='material.remove(\""+data+"\")'><i class='fa fa-trash'></i></button> &nbsp;<button class='btn btn-sm btn-secondary' onClick='material.buat(\""+data+"\")'>BUAT SPPD</button> &nbsp;"
               }else if (full.STATUS == "Dilaksanakan") {
                   return "<button class='btn btn-sm btn-outline-primary' onClick='material.cetak(\""+data+"\")'> SPPD</button><button class='btn btn-sm btn-outline-dark' onClick='material.laporan(\""+data+"\")'> ISI LAPORAN</button> &nbsp;"
               }else if (full.STATUS == "Selesai") {
                   return "<button class='btn btn-sm btn-outline-primary' onClick='material.cetak(\""+data+"\")'>SPPD</button> &nbsp;"
               } else{
                  return "<button class='btn btn-sm btn-info' onClick='material.selectdata(\""+data+"\")'><i class='fa fa-edit'> </i></button> &nbsp; <button class='btn btn-sm btn-danger' onClick='material.remove(\""+data+"\")'><i class='fa fa-trash'></i></button> &nbsp;";
              }

          }
          if (material.Recordmaterial.level()=='PETUGAS') {
            if (full.STATUS == 'Diajukan') {
                return"<button class='btn btn-sm btn-success' onClick='material.setuju(\""+data+"\")'><i class='fa fa-check'></i></button> &nbsp; <button class='btn btn-sm btn-danger' onClick='material.tolak(\""+data+"\")'><i class='fa fa-times'></i></button> &nbsp;"; 
            } else if (full.STATUS == "Disetujui") {
                return "<button class='btn btn-sm btn-secondary' onClick='material.buat(\""+data+"\")'>BUAT SPPD</button> &nbsp;"
            } else if (full.STATUS == "Ditolak") {
                return ""
            } else {
                return "<button class='btn btn-sm btn-outline-primary' onClick='material.cetak(\""+data+"\")'>CETAK SPPD</button> &nbsp;"
            }
        }

        if (material.Recordmaterial.level()=='PEMOHON') {
         if (full.STATUS == 'Selesai') {
            return""; 
        }
        if (full.STATUS == "Dilaksanakan") {
           return "<button class='btn btn-sm btn-outline-dark p' onClick='material.laporan(\""+data+"\")'>ISI LAPORAN</button> &nbsp;"
       }
       else{
           return ""
       }
   }
}
}
],
});
});
</script>
<script src="<?= base_url('assets');?>/js/print.min.js"></script>
<script src="<?= base_url('assets');?>/js/print.js"></script>
<script src="<?= base_url('assets');?>/js/main.js"></script>
<!-- <link href="<?= base_url();?>assets/css/print.min.css" rel="stylesheet"> -->
