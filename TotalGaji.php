<?php
if ($_SERVER['REQUEST_METHOD']=='POST'){
$golongan=$_POST['golongan'];
$status=$_POST['status'];
$anak=$_POST['anak'];
$lembur=$_POST['lembur'];

if ($golongan==1){
    $gaji=2300000;
}else if ($golongan==2){
    $gaji=3200000;
}else if ($golongan==3){    
    $gaji=4100000;
}else {
    $gaji=5100000;
}       

if ($status == "menikah"){
    $tunjanganIstri=0.1 * $gaji;
}else {
    $tunjanganIstri=0;
}

if ($anak > 0){
    $tunjangan_anak=0.05 * $gaji * $anak;
}else {
    $tunjangan_anak=0.15 * $gaji;
}

if ($lembur > 0){
    $gaji_lembur=100000 * $lembur;   
}else {
    $gaji_lembur=0;     
}
$total_gaji=$gaji + $tunjanganIstri + $tunjangan_anak + $gaji_lembur;
echo "gaji pokok: Rp. ".number_format($gaji,0,',','.')."<br>";
echo "tunjangan istri: Rp. ".number_format($tunjanganIstri,0,',','.')."<br>";
echo "tunjangan anak: Rp. ".number_format($tunjangan_anak,0,',','.')."<br>";
echo "gaji lembur: Rp. ".number_format($gaji_lembur,    0,',','.')."<br>";  
echo "total gaji: Rp. ".number_format($total_gaji,0,',','.')."<br>";
}
?>



