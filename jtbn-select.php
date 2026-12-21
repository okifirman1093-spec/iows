<?php
    include '../../config/hwkonek.php';
    date_default_timezone_set('Asia/Jakarta');
    $tanggal = date("Y-m-d H:i:s");
    $browser = $_SERVER['HTTP_USER_AGENT'];

    if (!empty($_SERVER['HTTP_CLIENT_IP']))   
          {$ip_address = $_SERVER['HTTP_CLIENT_IP'];}
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
        { $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];}
    else
          {$ip_address = $_SERVER['REMOTE_ADDR'];}

//ambil data cart
  if (isset($_POST['qnocartoricr'])) {

    $tgl = date("ymd-");
    $interval_24 = date('ymd-', strtotime("-24 day"));
    $interval_23 = date('ymd-', strtotime("-23 day"));
    $interval_22 = date('ymd-', strtotime("-22 day"));
    $interval_21 = date('ymd-', strtotime("-21 day"));
    $interval_20 = date('ymd-', strtotime("-20 day"));
    $interval_19 = date('ymd-', strtotime("-19 day"));
    $interval_18 = date('ymd-', strtotime("-18 day"));
    $interval_17 = date('ymd-', strtotime("-17 day"));
    $interval_16 = date('ymd-', strtotime("-16 day"));
    $interval_15 = date('ymd-', strtotime("-15 day"));
    $interval_14 = date('ymd-', strtotime("-14 day"));
    $interval_13 = date('ymd-', strtotime("-13 day"));
    $interval_12 = date('ymd-', strtotime("-12 day"));
    $interval_11 = date('ymd-', strtotime("-11 day"));
    $interval_10 = date('ymd-', strtotime("-11 day"));
    $interval_9 = date('ymd-', strtotime("-9 day"));
    $interval_8 = date('ymd-', strtotime("-8 day"));
    $interval_7 = date('ymd-', strtotime("-7 day"));
    $interval_6 = date('ymd-', strtotime("-6 day"));
    $interval_5 = date('ymd-', strtotime("-5 day"));
    $interval_4 = date('ymd-', strtotime("-4 day"));
    $interval_3 = date('ymd-', strtotime("-3 day"));
    $interval_2 = date('ymd-', strtotime("-2 day"));
    $interval_1 = date('ymd-', strtotime("-1 day"));

    $nocart = $tgl.$_POST['qnocartoricr'];
    $day24 = $interval_24.$_POST['qnocartoricr'];
    $day23 = $interval_23.$_POST['qnocartoricr'];
    $day22 = $interval_22.$_POST['qnocartoricr'];
    $day21 = $interval_21.$_POST['qnocartoricr'];
    $day20 = $interval_20.$_POST['qnocartoricr'];
    $day19 = $interval_19.$_POST['qnocartoricr'];
    $day18 = $interval_18.$_POST['qnocartoricr'];
    $day17 = $interval_17.$_POST['qnocartoricr'];
    $day16 = $interval_16.$_POST['qnocartoricr'];
    $day15 = $interval_15.$_POST['qnocartoricr'];
    $day14 = $interval_14.$_POST['qnocartoricr'];
    $day13 = $interval_13.$_POST['qnocartoricr'];
    $day12 = $interval_12.$_POST['qnocartoricr'];
    $day11 = $interval_11.$_POST['qnocartoricr'];
    $day10 = $interval_10.$_POST['qnocartoricr'];
    $day9 = $interval_9.$_POST['qnocartoricr'];
    $day8 = $interval_8.$_POST['qnocartoricr'];
    $day7 = $interval_7.$_POST['qnocartoricr'];
    $day6 = $interval_6.$_POST['qnocartoricr'];
    $day5 = $interval_5.$_POST['qnocartoricr'];
    $day4 = $interval_4.$_POST['qnocartoricr'];
    $day3 = $interval_3.$_POST['qnocartoricr'];
    $day2 = $interval_2.$_POST['qnocartoricr'];
    $day1 = $interval_1.$_POST['qnocartoricr'];
    
    $datpus = "SELECT no_cart,total_pcs,slok_bandrol,brand FROM cart_timbang_acc WHERE status_cart='PRESS BALE'
    AND (no_cart='$nocart' or no_cart = '$day1' or no_cart = '$day2'
    or no_cart = '$day3' or no_cart = '$day4'
    or no_cart = '$day5' or no_cart = '$day6'
    or no_cart = '$day7' or no_cart = '$day8'
    or no_cart = '$day9' or no_cart = '$day10'
    or no_cart = '$day11' or no_cart = '$day12'
    or no_cart = '$day13' or no_cart = '$day14'
    or no_cart = '$day15' or no_cart = '$day16'
    or no_cart = '$day17' or no_cart = '$day18'
    or no_cart = '$day19' or no_cart = '$day20'
    or no_cart = '$day21' or no_cart = '$day22'
    or no_cart = '$day23' or no_cart = '$day24'
    OR

      nocart_mix='$nocart' 
      or nocart_mix = '$day1' or nocart_mix = '$day2'
      or nocart_mix = '$day3' or nocart_mix = '$day4'
      or nocart_mix = '$day5' or nocart_mix = '$day6'
      or nocart_mix = '$day7' or nocart_mix = '$day8'
      or nocart_mix = '$day9' or nocart_mix = '$day10'
      or nocart_mix = '$day11' or nocart_mix = '$day12'
      or nocart_mix = '$day13' or nocart_mix = '$day14'
      or nocart_mix = '$day15' or nocart_mix = '$day16'
      or nocart_mix = '$day17' or nocart_mix = '$day18'
      or nocart_mix = '$day19' or nocart_mix = '$day20'
      or nocart_mix = '$day21' or nocart_mix = '$day22'
      or nocart_mix = '$day23' or nocart_mix = '$day24'
    ) AND slok_bandrol > 0 order by id_cart ASC";

    $idpress = $_POST['idpresbale'];
    $nmpress = $_POST['nmpressbale'];
    $id_user = $_POST['iduser'];
    $nm_user = $_POST['nmuser'];
    $boxbarcode = $_POST['boxbarcode'];
    $nocartmix='';   
   

    // echo $datpus;

    $result = mysqli_query($conn, $datpus);
  if (mysqli_num_rows($result) > 0) { // jika nocart ditemukan
      $res = mysqli_fetch_array($result);
      $no_cart = $res['no_cart'];        
      $totpcs = $res['total_pcs'];  
      $totslok = $res['slok_bandrol'];  
      $brand = $res['brand'];  
      $cekmix   = mysqli_query($conn, "SELECT `no_cartmix`,scan_ke,mix FROM cart_xbandrol_hasil WHERE no_cart='$no_cart'");    
      $tsmix     = mysqli_fetch_array($cekmix);    
      $nocartmix   = $tsmix['no_cartmix'];
      $scanke   = $tsmix['scan_ke'];
      $mix1   = $tsmix['mix'];
      if($brand=="DSB16"){
        $totpcs=1536;
      }
      $cbox      = mysqli_query($conn, "SELECT barcode_box,total_cart,total_pcs,total_slok FROM cart_xbox WHERE barcode_box='$boxbarcode'");
      $cexbox    = mysqli_num_rows($cbox);
      $isi       = mysqli_fetch_array($cbox);
      $totcart   = $isi['total_cart'] + 1;
      $totpcsbox    = $isi['total_pcs'];
      $totslokbox   = $isi['total_slok'];

      $jumlahpcs = $totpcsbox + $totpcs;
      $jumlahslok = $totslokbox + $totslok;

      $qfullbox    = mysqli_query($conn, "SELECT value_tool FROM tools_prg WHERE  brand='$brand' and nama_tool='QTY BATANG PER BOX'");
      $qtyfullbox = mysqli_fetch_array($qfullbox);
      $kondisifull = $qtyfullbox['value_tool'];
      
      if ($cexbox > 0) {

          if ($totpcsbox <  $kondisifull){
          mysqli_query($conn, "INSERT INTO log_jt_bandrol
          (iduser,namaby,aktivitas,ipaddress,tgl,device)
          values ('$id_user','$nm_user','UPDATE BOX $boxbarcode / $no_cart','$ip_address','$tanggal','$browser')");

          mysqli_query($conn, "UPDATE cart_xbox SET
            total_cart = '$totcart',
            total_pcs = '$jumlahpcs',
            total_slok = '$jumlahslok'
          WHERE barcode_box='$boxbarcode'");

          mysqli_query($conn, "INSERT INTO cart_xbox_detail
            (barcode_box,no_cart,jumlah_batang,jumlah_slok,tgl_scan,no_cartmix,scan_ke,mix)
             values ('$boxbarcode','$no_cart','$totpcs','$totslok','$tanggal','$nocartmix','$scanke','$mix1')");

          mysqli_query($conn, "UPDATE cart_timbang_acc SET
          status_cart='FINISH GOOD',
          tgl_finish='$tanggal',        
          id_jt_bandrol='$id_user',
          nama_jt_bandrol ='$nm_user'
          WHERE no_cart='$no_cart'"); 
          }else if ($totpcsbox >= $kondisifull){
            echo "boxpenuh";
          }

        }else { // jika belum ada barcode box
          mysqli_query($conn, "INSERT INTO log_jt_bandrol
          (iduser,namaby,aktivitas,ipaddress,tgl,device)
          values ('$id_user','$nm_user','ADD BOX $boxbarcode / $no_cart','$ip_address','$tanggal','$browser')");
  
          mysqli_query($conn, "INSERT INTO cart_xbox
          (barcode_box,id_pressbale,nama_pressbale,id_jt_bandrol,nama_jt_bandrol,total_cart,total_pcs,total_slok,tgl_create,brand)
          values ('$boxbarcode','$idpress','$nmpress','$id_user','$nm_user','1','$totpcs','$totslok','$tanggal','$brand')");

          mysqli_query($conn, "INSERT INTO cart_xbox_detail
              (barcode_box,no_cart,jumlah_batang,jumlah_slok,tgl_scan,no_cartmix,scan_ke,mix)
               values ('$boxbarcode','$no_cart','$totpcs','$totslok','$tanggal','$nocartmix','$scanke','$mix1')");

          mysqli_query($conn, "UPDATE cart_timbang_acc SET
          status_cart='FINISH GOOD',
          tgl_finish='$tanggal',        
          id_jt_bandrol='$id_user',
          nama_jt_bandrol ='$nm_user'
          WHERE no_cart='$no_cart'"); 
		      echo "dataINSET";
        }
    
  } else {
    echo "datakosong";
    //echo $datpus;
  }
 

  if ($nocartmix <> ''){
    $nocart=$nocartmix;
    $datpus = "SELECT no_cart,total_pcs,slok_bandrol,brand FROM cart_timbang_acc WHERE status_cart='PRESS BALE'
    AND (no_cart='$nocart')  order by id_cart ASC";

    $cekmix   = mysqli_query($conn, "SELECT `no_cartmix`,mix FROM cart_xbandrol_hasil WHERE no_cart='$nocart' ");    
    $tsmix     = mysqli_fetch_array($cekmix);    
    $nocartmix   = $tsmix['no_cartmix'];
    $mix2   = $tsmix['mix'];
// echo $datpus;
    $result = mysqli_query($conn, $datpus);
  if (mysqli_num_rows($result) > 0) { // jika nocart ditemukan
      $res = mysqli_fetch_array($result);
      $no_cart = $res['no_cart'];        
      $totpcs = $res['total_pcs'];  
      $totslok = $res['slok_bandrol'];  
      $brand = $res['brand'];  
      if($brand=="DSB16"){
        $totpcs=1536;
      }
      $qtymix   = mysqli_query($conn, "SELECT SUM(`qty_batang`) AS qty_batang FROM cart_timbang_hasil_acc WHERE no_cart='$nocart'");    
      $arrqtymix     = mysqli_fetch_array($qtymix);    
      $totpcs   = $arrqtymix['qty_batang'];

      $cbox      = mysqli_query($conn, "SELECT barcode_box,total_cart,total_pcs,total_slok FROM cart_xbox WHERE barcode_box='$boxbarcode'");
      $cexbox    = mysqli_num_rows($cbox);
      $isi       = mysqli_fetch_array($cbox);
      $totcart   = $isi['total_cart'] + 1;
      $totpcsbox    = $isi['total_pcs'];
      $totslokbox   = $isi['total_slok'];

      $jumlahpcs = $totpcsbox + $totpcs;
      $jumlahslok = $totslokbox ;
      
      if ($cexbox > 0) {

          if ($totpcsbox <  $kondisifull){
          mysqli_query($conn, "INSERT INTO log_jt_bandrol
          (iduser,namaby,aktivitas,ipaddress,tgl,device)
          values ('$id_user','$nm_user','UPDATE BOX $boxbarcode / $no_cart','$ip_address','$tanggal','$browser')");

          mysqli_query($conn, "UPDATE cart_xbox SET
            total_cart = '$totcart',
            total_pcs = '$jumlahpcs'
          WHERE barcode_box='$boxbarcode'");

          mysqli_query($conn, "INSERT INTO cart_xbox_detail
            (barcode_box,no_cart,jumlah_batang,jumlah_slok,tgl_scan,no_cartmix,scan_ke,mix)
             values ('$boxbarcode','$no_cart','$totpcs','0','$tanggal','$nocartmix','$scanke','$mix2')");

          // mysqli_query($conn, "UPDATE cart_timbang_acc SET
          // status_cart='FINISH GOOD',
          // tgl_finish='$tanggal',        
          // id_jt_bandrol='$id_user',
          // nama_jt_bandrol ='$nm_user'
          // WHERE no_cart='$no_cart'"); 

          mysqli_query($conn, "UPDATE cart_timbang_hasil_acc SET        
          sttmixbox='Y'
          WHERE no_cart='$nocart' AND scan_ke='$scanke'");

          // cek apakah cart premium sdh DI BOX SEMUA
          $qcek    = mysqli_query($conn, "SELECT min(scan_ke) as scan_ke FROM `cart_timbang_hasil_acc`
          where no_cart='$nocart' AND (sttmixbox = 'N' OR sttmixbox is null)  ");
         $qxx = mysqli_fetch_array($qcek);
         $valcekmix = $qxx['scan_ke'];
         if ($valcekmix <> ''){
          echo "error";

         }else{
         
           mysqli_query($conn, "UPDATE cart_timbang_acc SET
           status_cart='FINISH GOOD',
           slok_pack='0',        
           tgl_pack='$tanggal'
           WHERE no_cart='$nocart'");
              echo  $nocart;

         }

          }else if ($totpcsbox >= $kondisifull){
            echo "";
          }
        if ($jumlahslok >= 5){
          mysqli_query($conn, "UPDATE cart_timbang_acc SET
          status_cart='FINISH GOOD',
          slok_pack='0',        
          tgl_pack='$tanggal'
          WHERE no_cart='$nocart'");
        }

        }else { // jika belum ada barcode box
          mysqli_query($conn, "INSERT INTO log_jt_bandrol
          (iduser,namaby,aktivitas,ipaddress,tgl,device)
          values ('$id_user','$nm_user','ADD BOX $boxbarcode / $no_cart','$ip_address','$tanggal','$browser')");
  
          mysqli_query($conn, "INSERT INTO cart_xbox
          (barcode_box,id_pressbale,nama_pressbale,id_jt_bandrol,nama_jt_bandrol,total_cart,total_pcs,total_slok,tgl_create,brand)
          values ('$boxbarcode','$idpress','$nmpress','$id_user','$nm_user','1','$totpcs','$totslok','$tanggal','$brand')");

          mysqli_query($conn, "INSERT INTO cart_xbox_detail
              (barcode_box,no_cart,jumlah_batang,jumlah_slok,tgl_scan,no_cartmix,scan_ke,mix)
               values ('$boxbarcode','$no_cart','0','$totslok','$tanggal','$nocartmix','$scanke','$mix2')");

          // mysqli_query($conn, "UPDATE cart_timbang_acc SET
          // status_cart='FINISH GOOD',
          // tgl_finish='$tanggal',        
          // id_jt_bandrol='$id_user',
          // nama_jt_bandrol ='$nm_user'
          // WHERE no_cart='$no_cart'"); 
           // cek apakah cart premium sdh DI BOX SEMUA
           mysqli_query($conn, "UPDATE cart_timbang_hasil_acc SET        
           sttmixbox='Y'
           WHERE no_cart='$nocart' AND scan_ke='$scanke'");

           $qcek    = mysqli_query($conn, "SELECT min(scan_ke) as scan_ke FROM `cart_timbang_hasil_acc`
           where no_cart=' $nocart' AND (sttmixbox = 'N' OR sttmixbox is null)  ");
          $qxx = mysqli_fetch_array($qcek);
          $valcekmix = $qxx['scan_ke'];
          if ($valcekmix <> ''){
          }else{
          
            mysqli_query($conn, "UPDATE cart_timbang_acc SET
            status_cart='FINISH GOOD',
            slok_pack='0',        
            tgl_pack='$tanggal'
            WHERE no_cart='$nocart'");
          }
          if ($jumlahslok >= 5){
            mysqli_query($conn, "UPDATE cart_timbang_acc SET
            status_cart='FINISH GOOD',
            slok_pack='0',        
            tgl_pack='$tanggal'
            WHERE no_cart='$nocart'");
          }
		      echo "dataINSET";
        }
    
  } else {
    echo "datakosong2";
    //echo $datpus;
  }
  }

}  

if (isset($_POST['qpresbal'])) {//ambil data worker pressbale
  $ambilpack = "SELECT * FROM worker WHERE id_worker = '$_POST[qpresbal]' and job_worker like '%PRESS%'";
  $result = mysqli_query($conn, $ambilpack);  
   
  if (mysqli_num_rows($result) > 0) {
  $res = mysqli_fetch_array($result);
    echo $res['nama_worker'];
  } else {
    echo "datakosong";
  }
} 


if (isset($_POST['cekbox'])) { // cek no barcode box kembar
  $cekbox = "SELECT barcode_box FROM cart_xbox WHERE barcode_box = '$_POST[cekbox]' AND status_box ='PROSES'";
  $result = mysqli_query($conn, $cekbox);  

  $cekboxfix = "SELECT barcode_box FROM cart_xbox WHERE barcode_box = '$_POST[cekbox]' AND status_box ='FINISH GOOD'";
  $resultfix = mysqli_query($conn, $cekboxfix);  
   
  if (mysqli_num_rows($result) > 0) {
    
      echo "adaproses";
    
  }else if (mysqli_num_rows($resultfix) > 0){
    
      echo "adaselesai";
    
  }  
} 

if (isset($_POST['idpress'])) { // ambil id pressbale
  $ambilpack = "SELECT id_pressbale FROM cart_xbox WHERE barcode_box = '$_POST[idpress]'";
  $result = mysqli_query($conn, $ambilpack);  
   
if (mysqli_num_rows($result) > 0) {
  $res = mysqli_fetch_array($result);
    echo $res['id_pressbale'];    
  
} else {
  echo "null";
}
} 

if (isset($_POST['nmpress'])) { // ambil nama pressbale
  $ambilpack = "SELECT nama_pressbale FROM cart_xbox WHERE barcode_box = '$_POST[nmpress]'";
  $result = mysqli_query($conn, $ambilpack);  
   
if (mysqli_num_rows($result) > 0) {
  $res = mysqli_fetch_array($result);
    echo $res['nama_pressbale'];    
  
} else {
  echo "null";
}
} 
?>
