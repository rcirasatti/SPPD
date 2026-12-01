<script>
    model.masterModel = {
      pemohon:"<?= $session['NAMALENGKAP'];?>",
      idpemohon:"<?= $session['IDUSER'];?>",
      level:"<?= $session['LEVEL'];?>",
      JumlahDiajukanAll:"",
      JumlahDisetujuiAll:"",
      JumlahDilaksanakanAll:"",
      JumlahDitolakAll:"",
      
  }

  var material = {
    Recordmaterial: ko.mapping.fromJS(model.masterModel),
    Listmaterial: ko.observableArray([]),

}
material.selectDiajukan = function() {
     var url = "<?php echo site_url('Auth/getDataDiajukan') ?>";
    ajaxPost(url, material.Recordmaterial, function (res){
        console.log(res);
        material.Recordmaterial.JumlahDiajukanAll(res);
        // ko.mapping.fromJS(res[0], material.Recordmaterial);
    });
}
material.selectDisetujui = function() {
     var url = "<?php echo site_url('Auth/getDataDisetujui') ?>";
    ajaxPost(url, material.Recordmaterial, function (res){
        console.log(res);
        material.Recordmaterial.JumlahDisetujuiAll(res);
        // ko.mapping.fromJS(res[0], material.Recordmaterial);
    });
}
material.selectDilaksanakan = function() {
     var url = "<?php echo site_url('Auth/getDataDilaksanakan') ?>";
    ajaxPost(url, material.Recordmaterial, function (res){
        console.log(res);
        material.Recordmaterial.JumlahDilaksanakanAll(res);
        // ko.mapping.fromJS(res[0], material.Recordmaterial);
    });
}
material.selectDitolak = function() {
     var url = "<?php echo site_url('Auth/getDataDitolak') ?>";
    ajaxPost(url, material.Recordmaterial, function (res){
        console.log(res);
        material.Recordmaterial.JumlahDitolakAll(res);
        // ko.mapping.fromJS(res[0], material.Recordmaterial);
    });
}
</script>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Welcome... <?php echo $session['NAMALENGKAP']; ?></h1>
            <!-- <h1 class="page-header">Welcome... </h1> -->
        </div>
    </div>
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <!-- Row -->
        <div class="card-group">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="m-b-0"><i class="fa fa-sign-in text-warning"></i></h2>
                            <h3 class="" data-bind="text:material.Recordmaterial.JumlahDiajukanAll">2456</h3>
                            <h6 class="card-subtitle">JUMLAH PENGAJUAN</h6></div>
                            <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <!-- Column -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-email-open-outline text-success"></i></h2>
                                <h3 class="" data-bind="text:material.Recordmaterial.JumlahDisetujuiAll">546</h3>
                                <h6 class="card-subtitle">SPPD BELUM DIBUAT</h6></div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h2 class="m-b-0"><i class="mdi mdi-note-multiple text-purple"></i></h2>
                                    <h3 class="" data-bind="text:material.Recordmaterial.JumlahDilaksanakanAll">$24561</h3>
                                    <h6 class="card-subtitle">BELUM DILAPORKAN</h6></div>
                                    <div class="col-12">
                                        <div class="progress">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column -->
                        <!-- Column -->
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <h2 class="m-b-0"><i class="mdi mdi-buffer text-danger"></i></h2>
                                        <h3 class="" data-bind="text:material.Recordmaterial.JumlahDitolakAll">$30010</h3>
                                        <h6 class="card-subtitle">PENGAJUAN DITOLAK</h6></div>
                                        <div class="col-12">
                                            <div class="progress">
                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Row -->
                        <div class="row">

                            <script>
                               $(document).ready(function () { 
                                material.selectDiajukan();
                                material.selectDisetujui();
                                material.selectDilaksanakan();
                                material.selectDitolak();
                            });
                        </script>