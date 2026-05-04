
       <?php
	   function bobot($nilai){
			if($nilai=="A") return 4;
			elseif($nilai=="B") return 3;
			elseif($nilai=="C") return 2;
			else return 0;
}
       $no = 1;
       foreach ($daftar as $mhs){
        echo "Daftar Nilai <br>";
         echo "NIM : {$mhs['nim']} <br>";
         echo "Nama : {$mhs['nama']} <br>";
         echo "Nilai : <br>";
         echo"<table>";
            echo "<th>No</th>";
            echo "<th>Nama MK</th>";
            echo "<th>SKS</th>";
            echo "<th>nilai</th>";
                echo"<tr>";
                    echo "<td>1<td>";
                    echo "<td>Algoritma<td>";
                    echo "<td>{$mhs['sks_algo']}<td>";
                    echo "<td>{$mhs['nilai_algo']}<td>";
                echo"</tr>";
                echo"<tr>";
                    echo "<td>2<td>";
                    echo "<td>Pem Web<td>";
                    echo "<td>{$mhs['sks_pweb']}<td>";
                    echo "<td>{$mhs['nilai_pweb']}<td>";
                echo"</tr>";
                echo"<tr>";
                    echo "<td>3<td>";
                    echo "<td>Peng Citra<td>";
                    echo "<td>{$mhs['sks_pcd']}<td>";
                    echo "<td>{$mhs['nilai_pcd']}<td>";
                echo"</tr>";
			echo "<hr>";
                
         echo "</table>" ;
		
    $total_sks = 0;
    $total_nilai = 0;

    $bobot1 = bobot($mhs['nilai_algo']);
    $total_sks += $mhs['sks_algo'];
    $total_nilai += $bobot1 * $mhs['sks_algo'];
  
    $bobot2 = bobot($mhs['nilai_pweb']);
    $total_sks += $mhs['sks_pweb'];
    $total_nilai += $bobot2 * $mhs['sks_pweb'];

    $bobot3 = bobot($mhs['nilai_pcd']);
    $total_sks += $mhs['sks_pcd'];
    $total_nilai += $bobot3 * $mhs['sks_pcd'];


 

    $ip = $total_nilai / $total_sks;

    echo "<br>IP: ".number_format($ip,2);
         echo "<br><br>";

         $no++;
       }
       ?>
