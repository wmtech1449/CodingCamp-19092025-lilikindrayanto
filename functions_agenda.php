    <?php
    include "db_connect.php";
//    print_r($_POST);
//	exit();
//	echo "masuk";
     if(isset($_POST["Submit"]))
	 {
//	 	echo "masuk";
	 	$lacara=$_POST["acara"];
		
		if($lacara =="")
		{
			echo "<script type=\"text/javascript\">
			  alert(\"Isian Kosong.. \");
			  window.location = \"isi_agenda_update.php\"
			  </script>";
		}
		else
		{	  
			$llokasi=$_POST["lokasi"];
	//		$lwaktu=$_POST["waktu"];
			$lketerangan=$_POST["keterangan"];
			$ltgl_mulai=$_POST["tgl_mulai"];
			$lwaktu_mulai=$_POST["waktu_mulai"];
			$ltgl_selesai=$_POST["tgl_selesai"];
			$lwaktu_selesai=$_POST["waktu_selesai"];
			$sql = "INSERT into agendakantor (acara,lokasi ,keterangan,date,tgl_mulai,waktu_mulai,tgl_selesai,waktu_selesai)
						   values ('$lacara','$llokasi','$lketerangan',now(),'$ltgl_mulai','$lwaktu_mulai','$ltgl_selesai','$lwaktu_selesai')";
	 //                      echo "hasil=".$sql;
	 //                     exit();
						   $result = mysqli_query($db, $sql);
		 
			if(!isset($result))
			{
			  echo "<script type=\"text/javascript\">
				  alert(\"Insert Agenda Gagal.\");
 //                 window.location = \"index.php\"
				  </script>";
			}
			else {
				echo "<script type=\"text/javascript\">
				alert(\"Insert Agenda Sukses.\");
				window.location = \"isi_agenda_update.php\"
			  </script>";
			}
		}
	}
      
      if(isset($_POST["Cancel"]))
	  {
	          echo "<script type=\"text/javascript\">
  //              alert(\"Insert Agenda Sukses.\");
               window.location = \"isi_agenda_update.php\"
              </script>";
     
     }

	if(isset($_POST["Export"])){

          header('Content-Type: text/csv; charset=utf-8');
          header('Content-Disposition: attachment; filename=agenda.csv');
          $output = fopen("php://output", "w");
 //         $con = getdb();
 			$add_head=array('No','Acara', 'Date', 'Keterangan', 'Lokasi','Waktu');
          fputcsv($output,$add_head );
          $query = "SELECT * from agendakantor ";
          $result = mysqli_query($db, $query);
          while($row = mysqli_fetch_assoc($result))
          {
               fputcsv($output, $row);
          }
          fclose($output);
     }	 
     
     function get_agenda_kantor(){
	 global $db;
//        $con = getdb();
//		$con=$db;
        $Sql = "SELECT * FROM agendakantor order by date desc";
        $result = mysqli_query($db, $Sql);
        if (mysqli_num_rows($result) > 0) {
         echo "<div class='table-responsive'><table id='myTable' class='table table-striped table-bordered'>
                 <thead><tr bgcolor='#D3D3D3'>
				<th>No</th>
				<th>Kegiatan</th>
				<th>Tgl Mulai</th>
				<th>Waktu Mulai</th>
				<th>Tgl Selesai</th>
				<th>Waktu Selesai</th>
				<th>Lokasi</th>
				<th>Keterangan</th>
				</tr></thead><tbody>";
		$nomor=0;					
         while($row = mysqli_fetch_assoc($result)) {
             echo "<tr><td>" . ++$nomor."</td>
                       <td>" . $row['acara']."</td>
                       <td>" . $row['tgl_mulai']."</td>
					   <td>" . $row['waktu_mulai']."</td>
					   <td>" . $row['tgl_selesai']."</td>
					   <td>" . $row['waktu_selesai']."</td>
                       <td>" . $row['lokasi']."</td>
                       <td>" . $row['keterangan']."</td>"
           				   ."</tr>";
	//				   echo $row['jumlah'];
         }

         echo "</tbody></table></div>";

    } else {
         echo "you have no records";
    }
   }

    if(isset($_POST["Update"]))
	 {
//	 	echo "masuk";
//		$lno=$_POST["no"];
	 	$lacara=$_POST["acara"];
		$llokasi=$_POST["lokasi"];
//		$lwaktu=$_POST["waktu"];
		$lketerangan=$_POST["keterangan"];
		$ltgl_mulai=$_POST["tgl_mulai"];
		$lwaktu_mulai=$_POST["waktu_mulai"];
		$ltgl_selesai=$_POST["tgl_selesai"];
		$lwaktu_selesai=$_POST["waktu_selesai"];
	 	$sql = "UPDATE `agendakantor` SET `acara`='$lacara',`date`=now(),`keterangan`='$lketerangan',`lokasi`='$llokasi', tgl_mulai='$ltgl_mulai',waktu_mulai='$lwaktu_mulai',tgl_selesai='$ltgl_selesai',waktu_selesai='$lwaktu_selesai' WHERE acara='$lacara'";
 //                      echo "hasil=".$sql;
  //                    exit();
                       $result = mysqli_query($db, $sql);
	 
            if(!isset($result))
            {
              echo "<script type=\"text/javascript\">
                  alert(\"Update Agenda Gagal.\");
 //                 window.location = \"index.php\"
                  </script>";
            }
            else {
                echo "<script type=\"text/javascript\">
                alert(\"Update Agenda Sukses.\");
                window.location = \"isi_agenda_update.php\"
              </script>";
            }
		}
      
?>
