function goBack() {
    window.history.back();
}

setTimeout(function () {
    document.getElementById("barcode_box").focus();
    return false;
}, 500); // load autofocus 1 second

// setTimeout(function () {
//     var idworker = $("#idworker").val();
//     $.ajax({
//         url: 'bandroljs/bandrol-select.php',
//         method: 'POST',
//         data: {idworker:idworker},
//         success: function (data) {
//             document.getElementById('hasil-bandrol').innerHTML = (data);
//         }
//     });    
//     $.ajax({
//         url: 'bandroljs/action-select.php',
//         method: 'POST',
//         data: {},
//         success: function (data) {
//             document.getElementById('action-bandrol').innerHTML = (data);
//         }
//     });
// }, 500);

document.getElementById('barcode_box').onchange = function (e) {
    document.getElementById('invalid-barcode_box').innerHTML = '';
    if (e) {

        var ambilcekbox = $("#barcode_box").val();

        if (ambilcekbox != "") {
            $.ajax({
                url: 'bnjs/jtbn-select.php',
                method: 'POST',
                data: {
                    cekbox: ambilcekbox
                },
                
                success: function (data) {
                    if (data == '') {                                          
                        document.getElementById('idpressbale').value = '';  
                        document.getElementById('idpressbale').focus();
                        return false;
                    } else if (data == 'adaproses'){         
                        $.ajax({//tampilkan id PRESS BALE
                            url: 'bnjs/jtbn-select.php',
                            method: 'POST',
                            data: {
                                idpress: ambilcekbox
                            },
                            success: function (dataid) {
                                document.getElementById('idpressbale').value = (dataid);

                            }
                        });
                        $.ajax({//tampilkan nama PRESS BALE
                            url: 'bnjs/jtbn-select.php',
                            method: 'POST',
                            data: {
                                nmpress: ambilcekbox
                            },
                            success: function (datanm) {
                                document.getElementById('namapressbale').value = (datanm);

                            }
                        });               
                        
                        $.ajax({
                            url: 'bnjs/box-select.php',
                            method: 'POST',
                            data: {
                                qbox: ambilcekbox
                            },
                            success: function (databox) {                                    
                                document.getElementById('data-box').innerHTML = (databox);                        
                            }
                        });
                        

                        document.getElementById('nocart').focus();




                    }else if (data == 'adaselesai'){
                        document.getElementById('invalid-barcode_box').innerHTML = "<strong class='text-danger'><i class='fe-x-circle'></i> barcode sudah finish good</strong>";                        
                        document.getElementById('barcode_box').focus();
                    }
                }
            });

        } else {
            $('#barcode_box').html('');
            document.getElementById('barcode_box').focus();
        }        
    }
};


document.getElementById('idpressbale').onchange = function (e) {
    document.getElementById('invalid-idpressbale').innerHTML = '';

    if (e) {
        var ambilpresbale = $("#idpressbale").val();

        if (ambilpresbale != "") {
            $.ajax({
                url: 'bnjs/jtbn-select.php',
                method: 'POST',
                data: {
                    qpresbal: ambilpresbale
                },
                success: function (data) {
                    if (data == 'datakosong') {
                        document.getElementById('invalid-idpressbale').innerHTML = "<strong class='text-danger'><i class='fe-x-circle'></i> id tidak sesuai</strong>";                        
                        document.getElementById('namapressbale').value = '';                        
                        document.getElementById('idpressbale').value = '';  
                        document.getElementById('idpressbale').focus();
                        return false;
                    } else {
                        document.getElementById('namapressbale').value = (data);
                        document.getElementById('nocart').focus();
                    }
                }
            });

        } else {
            $('#namapressbale').html('');
            document.getElementById('idpressbale').focus();
        }
    }
};

document.getElementById('nocart').onchange = function (e) {
    document.getElementById('invalid-nocart').innerHTML = '';

    if (e) {
        var ambilnocart = $("#nocart").val();
        var idpresbale = $("#idpressbale").val();
        var nmpressbale = $("#namapressbale").val();
        var iduser = $("#iduser").val();
        var nmuser = $("#nmuser").val();
        var box_barcode = $("#barcode_box").val();

        if (ambilnocart != "") {
            $.ajax({
                url: 'bnjs/jtbn-select.php',
                method: 'POST',
                data: {
                    qnocartoricr: ambilnocart,
                    iduser:iduser,
                    nmuser:nmuser,
                    nmpressbale:nmpressbale,
                    idpresbale:idpresbale,
                    boxbarcode:box_barcode

                },
                success: function (data) {
                    if (data == 'datakosong') { // jika no cart tidak ada
                        document.getElementById('invalid-nocart').innerHTML = "<strong class='text-danger'><i class='fe-x-circle'></i> no cart tidak sesuai</strong>";                        
                        document.getElementById('nocart').value = '';                                                
                        document.getElementById('nocart').focus();
                        return false;
                    }else if (data == 'boxpenuh'){
                        document.getElementById('invalid-nocart').innerHTML = "<strong class='text-danger'><i class='fe-x-circle'></i> BOX SUDAH PENUH</strong>";                        
                        document.getElementById('nocart').focus();
                    } else {
                            $.ajax({
                                url: 'bnjs/box-select.php',
                                method: 'POST',
                                data: {
                                    qbox: box_barcode
                                },
                                success: function (databox) {                                    
                                    document.getElementById('data-box').innerHTML = (databox);                        
                                }
                            });
                        document.getElementById('nocart').value = '';                                                
                        document.getElementById('nocart').focus();                        
                    }
                }
            });

        } else {
            $('#namapressbale').html('');
            document.getElementById('idpressbale').focus();
        }
    }
};