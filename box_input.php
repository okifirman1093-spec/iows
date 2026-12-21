<div class="container-fluid">

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Aplikasi</a></li>
                    <li class="breadcrumb-item active">Input Box</li>
                </ol>
            </div>
            <h4 class="page-title">INPUT BOX</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-4">
        <div class="card-box ribbon-box">
            <div class="ribbon ribbon-primary float-left"><i class="mdi mdi-access-point mr-1"></i>
                Scan No Cart
            </div>
            <h5 class="text-primary float-right mt-0">Detail Cart</h5>

            <div class="ribbon-content">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="font-15 text-muted mb-2 mt-2">Barcode BOX:</h4>
                        <input type="text" class="form-control" name="barcode_box" id="barcode_box" autofocus>
                        <div id="invalid-barcode_box"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <h4 class="font-15 text-muted mb-2 mt-2">ID Press Bale:</h4>
                        <input type="text" class="form-control" name="idpressbale" id="idpressbale">
                        <div id="invalid-idpressbale"></div>
                    </div>
                    <div class="col-lg-6">
                        <h4 class="font-15 text-muted mb-2 mt-2">Nama Press Bale :</h4>
                        <input type="text" class="form-control" name="namapressbale" id="namapressbale"  readonly>
                    </div>
                </div>
                <div class="row mt-2 mb-2">
                    <div class="col-lg-12">
                        <h4 class="font-15 text-muted mb-2 mt-2">NO CART :</h4>
                        <input type="text" class="form-control" name="nocart" id="nocart">
                        <input type="hidden" value = "<?php echo $userid; ?>" name="iduser" id="iduser">
                        <input type="hidden" value = "<?php echo $namaworker; ?>" name="nmuser" id="nmuser">
                        <div id="invalid-nocart"></div>
                    </div>
                </div>
            </div>
        </div>
        <div id="jumlah-slop"></div>
    </div>
    <div class="col-lg-8">
        <div class="card-box ribbon-box">
            <div class="ribbon ribbon-success float-left"><i class="mdi mdi-access-point mr-1"></i>
                Isi BOX
            </div>
                <div id="data-box"></div>            
        </div>
    </div>
</div><!-- end row -->
</div> <!-- container -->