<div id="institucional">
	<h3>El Faro</h3>
	<?php

	if ($handle = opendir(base_url().'~prensa/')) {
	    /* This is the correct way to loop over the directory. */
	    while (false !== ($entry = readdir($handle))) {
	        echo "$entry\n";
	    }

	    closedir($handle);
	}
	?>

</div>