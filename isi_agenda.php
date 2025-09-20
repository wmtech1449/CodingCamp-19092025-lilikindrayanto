   <?php
   include "db_connect.php";
   include "functions_agenda.php";
   ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" crossorigin="anonymous">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
        <script src="/budaya/js/bootstrap.min.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <div id="wrap">
            <div class="container" >
                <div class="row">
<!--                    <form class="form-horizontal" action="functions.php" method="post" name="upload_excel" enctype="multipart/form-data">
-->                    <form class="form-horizontal" action="functions_agenda.php" method="post" name="isi_agenda" enctype="multipart/form-data">
                        <fieldset>
                            <!-- Form Name -->
                            <legend>Isi Agenda Kantor</legend>
   					<div class="row">
					<div class="col-sm-11 col-xs-12">
                                    <div class="form-group">
                                        <label>Kegiatan</label>
                                        <input type="text" class="form-control" id="" name="acara" />
                                    </div>
                                </div>
							</div>
<!--						
						<div class="row">			
					<div class="col-sm-11 col-xs-12">
							<div class="form-group">
							<label>Waktu</label>
					                                    <input type="date" name="from" size="30" value="<?php echo date('Y-m-d'); ?>">
        &nbspsampai&nbsp&nbsp&nbsp
				<input type="date" name="to" size="30" value="<?php echo date('Y-m-d'); ?>">
							</div>
						</div>
						</div>
-->				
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
					<div class="col-sm-11 col-xs-12">
                                    <div class="form-group">
                                        <label>Lokasi</label>
                                        <input type="text" class="form-control" id="" name="lokasi" />
                                    </div>
                                </div>
							</div>
							
							<div class="row">
					<div class="col-sm-11 col-xs-11">
                                    <div class="form-group">
                                        <label>Keterangan</label>
                                        <input type="text" class="form-control" id="" name="keterangan" />
                                    </div>
                                </div>
							</div>
					<!--<div class="row">
					<div class="col-sm-11 col-xs-11">
                                    <div class="form-group">
                                        <label>Aksi</label>
    <a href="ajax_delete_agenda.php?r=<?=$row['acara']?>" style="text-decoration: none" onClick="return confirm('Yakin Hapus Agenda <?=$row['acara']?>?')">
    <font face='tahoma' size='2'><u>Hapus</u></font></a>&nbsp&nbsp
    <a href="page_update_agenda.php?r=<?=$row['acara']?>" style="text-decoration: none" title="Edit"><font face='tahoma' size='2'><u>Edit</u></font></a>
                                    </div>
                                </div>
							</div>-->							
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
                        </fieldset>
                    </form>
                </div>	
			
            </div>
        </div>
		<div id="wrap">
            <div class="container">
                <div class="row">
          <!--      <form class="form-horizontal" action="functions.php" method="post" name="upload_excel"-->
                <form class="form-horizontal" action="functions_buku.php" method="post" name="view_isi_agenda"				
                          enctype="multipart/form-data">
                      <div class="form-group">
						<div class="col-sm-11 col-xs-12">
						</br>
						   <?php
						   get_agenda_kantor();
						   ?>
						</div>
                       </div>
                </form>
     </div></div></div>      
 	<div>
          <!--      <form class="form-horizontal" action="functions.php" method="post" name="upload_excel"-->
                <form class="form-horizontal" action="functions_agenda.php" method="post" name="dwl_agenda"
				
                          enctype="multipart/form-data">
                      <div class="form-group">
                                <div class="col-md-4 col-md-offset-4">
                                    <input type="submit" name="Export" class="btn btn-success" value="export to excel"/>
                                </div>
                       </div>
                </form>
     </div>	  
    </body>
    </html>

