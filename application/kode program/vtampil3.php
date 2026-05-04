
  <?php
    echo "Cara-1<br>";
    $i=1;
    foreach ($daftar as $dt) {
        echo "data ke-$i : {$dt} <br>";
        $i++;
    }

    echo "Cara-2<br>";
    $i=1;
    for ($i=0;$i<sizeof($daftar);$i++) {
      $no=$i+1;
      $data=$daftar[$i];
      echo "data ke-{$no} : {$data} <br>";
    }
  ?>