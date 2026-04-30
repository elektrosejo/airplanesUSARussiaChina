<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>AIRPLANES</title>
</head>
<body>
	<?php 
		$selectedstate='';
			if (isset($_GET['state'])) 
			{
				$selectedstate=$_GET['state'];
			}
			echo "<br>";
	?>

	<form method="GET">
		<select name="state">
			<option value="ALL">ALL</option>
			<option value="USA" <?= $selectedstate=='USA'?'selected':'' ?>>USA</option>
			<!--<option value="USA">USA</option>-->
			<option value="RUSSIA" <?= $selectedstate=='RUSSIA'?'selected':'' ?>>RUSSIA</option>

			<!--<option value="RUSSIA">RUSSIA</option>-->
			<option value="CHINA" <?= $selectedstate=='CHINA'?'selected':'' ?>>CHINA</option>

			<!--<option value="CHINA">CHINA</option>-->
		</select>
		<button type="submit">CHOOSE</button>
	</form>
	<?php 
		if ($selectedstate==='ALL') 
		{
			echo "<br>You choosed  <b>".$selectedstate. "</b> states, infact:
			<br>- <b>USA</b>, 
			<br>- <b>RUSSIA</b>  
			<br>- <b>CHINA</b>.<br>";
			echo "Look all airplanes down from  <b>".$selectedstate."</b> countries!";
		}
		else
		{
			echo "<br>You choosed  <b>".$selectedstate."</b>! <br>Let's look all <b>".$selectedstate."</b> airplanes down!";
		}
		echo "<br>";
		
		$airplanes=
		[
			'USA'=>[
					['name'=>'F-22 RAPTOR','img'=>'f22.jpg','site'=>'f22.html'],
			        ['name'=>'F-35 Lightning II','img'=>'f35.jpg','site'=>'f35.html'],
			        ['name'=>'F-16 Fighting Falcon','img'=>'f16.jpg','site'=>'f16.html'],
			        ['name'=>'B-2 Spirit','img'=>'b2.jpg','site'=>'b2.html'],
			        ['name'=>'C-17 Globemaster III','img'=>'c17.jpg','site'=>'c17.html']
			       ],


			'RUSSIA'=>[
						['name'=>'Sukhoi Su-35','img'=>'su35.jpg','site'=>'su35.html'],
						['name'=>'Sukhoi Su-57','img'=>'su57.jpg','site'=>'su57.html'],
						['name'=>'MiG-29','img'=>'mig29.jpg','site'=>'mig29.html'],
						['name'=>'Tupolev Tu-160','img'=>'tu160.jpg','site'=>'tu160.html'],
						['name'=>'Tupolev Tu-95','img'=>'tu95.jpg','site'=>'tu95.html']
					 ],
			'CHINA'=>[
						['name'=>'Chengdu J-20','img'=>'j20.jpg','site'=>'j20.html'],
						['name'=>'Chengdu J-10','img'=>'j10.jpg','site'=>'j10.html'],
						['name'=>'Shenyang J-11','img'=>'j11.jpg','site'=>'j11.html'],
						['name'=>'Shenyang J-16','img'=>'j16.jpg','site'=>'j16.html'],
						['name'=>'Shenyang J-15','img'=>'j15.jpg','site'=>'j15.html']
		   			 ]
		];

		foreach ($airplanes as $state=>$modelpicture) 
			{
				if ($selectedstate===$state || $selectedstate==='ALL' || $selectedstate==='') 
				{
					echo "<h1 style='text-align:center;'>War airplanes of $state</h1><br><br>";

		        	// 👇 GRID wrapper (inline CSS)
		        	echo "<div style='display:grid; grid-template-columns: repeat(3,1fr); gap:20px;'>";
				        foreach ($modelpicture as $plane) 
							{
								echo "
									<div style='border:1px solid #ccc; padding:15px; text-align:center; border-radius:10px;'>
										<h2>{$plane['name']}</h2>
						                <p>
						                    This is: <b>{$plane['name']}</b>, famous airplane from 
						                    <b>$state</b> country!
						                </p>

						                <p>
						                    Look the model 
						                    <a href='sites/{$plane['site']}' target='_blank'>here!</a>
						                </p>

						                <img src='images/{$plane['img']}' 
						                     style='width:100%; height:200px; object-fit:cover; border-radius:8px;'>
					            	</div>
								";						
							}
		        	echo "</div>";

		        	
				echo "<br><br><hr>";
				}
			}
	?>

</body>
</html>





