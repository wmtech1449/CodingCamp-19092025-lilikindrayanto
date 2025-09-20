   <?php
   include "db_connect.php";
 //  include "functions_agenda.php";
//
   ?>
   <style>
   .table-responsive
   {
   	width:1000px;
   }
   </style>
      
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" crossorigin="anonymous">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
        <script src="/budaya/js/bootstrap.min.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <div id="wrap">
            <div class="container" style="margin-left:15px">
                <div class="row">
<!--                    <form class="form-horizontal" action="functions.php" method="post" name="upload_excel" enctype="multipart/form-data">
-->                    <form class="form-horizontal" action="functions_agenda.php" method="post" name="isi_agenda" enctype="multipart/form-data">
                        <fieldset>
                            <!-- Form Name -->
                            <legend>Isi Agenda Kantor</legend>
   					<div class="row">
					<div class="col-sm-9 col-xs-9">
                                    <div class="form-group">
                                        <label style="margin-left:15px">Kegiatan</label>
                                        <input style="margin-left:15px" type="text" class="form-control" id="" name="acara" />
                                    </div>
                                </div>
							</div>
						
						<div class="row-inline">			
					<div class="col-sm-4 col-xs-4">
							<div class="form-group">
							
							<label >Tanggal Awal</label>&nbsp&nbsp&nbsp&nbsp
							<input type="date" name="tgl_mulai" size="30" value="<?php echo date('Y-m-d'); ?>" >&nbsp&nbsp&nbsp&nbsp
							<label>Waktu Awal</label>	
						</div></div></div>														

						<div class="row">		
					<div class="col-sm-1 col-xs-1">
							<div class="form-group"> 
							<input  type="text" class="form-control" id="" name="waktu_mulai" />
					</div></div></div>
        
						<div class="row-inline">			
					<div class="col-sm-4 col-xs-4">
							<div class="form-group">
							
							<label>Tanggal Akhir</label>&nbsp&nbsp&nbsp
							<input type="date" name="tgl_selesai" size="30" value="<?php echo date('Y-m-d'); ?>">&nbsp&nbsp&nbsp&nbsp
							<label>Waktu Akhir</label>	
						</div></div></div>														

						<div class="row">		
					<div class="col-sm-1 col-xs-1">
							<div class="form-group"> 
							
							<input  type="text" class="form-control" id="" name="waktu_selesai" />
					</div></div></div>
							
					<div class="row">
					<div class="col-sm-9 col-xs-9">
                                    <div class="form-group">
                                        <label style="margin-left:15px">Lokasi</label>
                                        <input style="margin-left:15px" type="text" class="form-control" id="" name="lokasi" />
                                    </div>
                                </div>
							</div>
							
							<div class="row">
							<div class="col-sm-9 col-xs-9">
                                    <div class="form-group">
                                        <label style="margin-left:15px">Keterangan</label>
                                        <input style="margin-left:15px" type="text" class="form-control" id="" name="keterangan" />
                                    </div>
                                </div>
							</div>
							
						<div class="row actionButton">
						<div class="col-sm-6 col-xs-6">
							<button id="btn_save" type="submit" class="btn btn-success" tabindex="" name="Submit">
								<i class="fa fa-check"></i>
								Simpan
							</button>
							<button id="btn_cancel" type="submit" class="btn btn-danger" tabindex="" name="Cancel">
								<i class="fa fa-times"></i>
								Batal
							</button>
						</div>
                        </div>	
						   
	             <div class="row">
                     <div class="col-sm-11 col-xs-12">
					 <div class="form-group">
					 </br>
<?php
	$msg="";


//	 if(isset($_POST['Submit']))
	 {
/*
		$from=$_POST['from'];
		$to=$_POST['to'];
		
		$xfilename1 = "agenda_".$to;   
		$folder = "c:\\"."xampp2\\"."htdocs\\"."budaya\\"."download\\";
		$xfilename= $folder.$xfilename1;
//		echo $xfilename;
		$fcsve = fopen($xfilename, 'w');		

 //		header('Content-Type: text/csv; charset=utf-8');
 //         header('Content-Disposition: attachment; filename=kepuasan.csv');
//          $fcsve = fopen("php://output", "w");         
//		  $fcsve = fopen($folder, "w");
		
		$sql = "select * from saran where  DATE(date) >= '$from' and DATE(date) <= '$to' order by date desc";
		echo "";
		$query=mysqli_query ($db,$sql )or die (mysqli_error());
  
 	   $add_head=array('Nama','Alamat','No. Kontak','Saran','Date');
	 //  fputcsv($fcsve,$add_head );
	   if  (!fputcsv($fcsve, $add_head))	
			 $msg.="Error add header to csv file <b>$xdbname5a</b>!<br>";
*/
		$sql = "select * from agendakantor order by date desc";
//		echo $sql;
		$query=mysqli_query ($db,$sql )or die (mysqli_error());


 		if (mysqli_num_rows($query) > 0) 
		{
?>		
         <div class='table-responsive' style="margin-left:15px">
		 <table id='myTable' class='table table-striped table-bordered' style='font-size:12px;font-family:Arial;'>
			<thead>
			<tr bgcolor="#D3D3D3">
				<th>No</th>
				<th>Kegiatan</th>
				<th>Tgl Mulai</th>
				<th>Waktu Mulai</th>
				<th>Tgl Selesai</th>
				<th>Waktu Selesai</th>
				<th>Lokasi</th>
				<th>Keterangan</th>
				<th>Date</th>
				<th>Aksi</th>
			</tr>
			</thead>
			<tbody>
<?php							
		$nomor=0;					
         while($row = mysqli_fetch_assoc($query)) 
		 {
?>		 
			<tr>
			<td><?=++$nomor;?></td>
			<td><?=$row['acara'];?></td>
			<td><?=$row['tgl_mulai'];?></td>
			<td><?=$row['waktu_mulai'];?></td>
			<td><?=$row['tgl_selesai'];?></td>
			<td><?=$row['waktu_selesai'];?></td>
			<td><?=$row['lokasi'];?></td>
			<td><?=$row['keterangan'];?></td>
			<td><?=$row['date'];?></td>
			<td align='left' >
			 <a href="update_agenda.php?r=<?=$row['acara']?>" style="text-decoration: none" title="Edit"><font face='tahoma' size='2'><u>Edit</u></font></a>
    		<a href="ajax_delete_agenda.php?r=<?=$row['acara']?>" style="text-decoration: none" onClick="return confirm('Yakin Hapus Agenda <?=$row['acara']?>?')">
    <font face='tahoma' size='2'><u>Hapus</u></font></a>&nbsp&nbsp
   
    		</td>			
			</tr>
<?php	
//			$add_reccsv = array($row['nama'],$row['alamat'],$row['nokontak'],$row['saran'],$row['date']);
			
//			if  (!fputcsv($fcsve, $add_reccsv))	
//			$msg.="Error add record to csv file <b>$xfilename</b>!<br>";
         }
?>
	</tbody>
	
<?php
//		 	fclose($fcsve);
		}	
		}
?>						
			</table>			
						</div>
                       </div>
					   </div>
			 </fieldset>		   
                </form>
     </div>   
 	<div>
      
               <form class="form-horizontal" action="functions_agenda.php" method="post" name="dwl_agenda"
                          enctype="multipart/form-data">
                      <div class="form-group">
                                <div class="col-md-1 col-md-offset-4">
                                    <input type="submit" name="Export" class="btn btn-success" value="export to excel"/>
                                </div>
                       </div>
				</form>
			
     </div>	  
    </body>
    </html>

