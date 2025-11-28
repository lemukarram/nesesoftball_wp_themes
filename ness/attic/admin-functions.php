<?php

add_shortcode( 'playeradmin' , 'playeradmin_cb' );
function playeradmin_cb($atts, $content){
 $user = wp_get_current_user();
 if (isset ($user) && $user->id > 0 && current_user_can('edit_pages')){
	global $wpdb;
	extract( shortcode_atts( array('season' => '', 'style' => 'none', 'printable' => false), $atts ) );
	global $wp_query;
	$seasonFilter = $_GET['season'];
	$query = "SELECT * FROM {$wpdb->prefix}players p ORDER BY p.name_last, p.name_first ";

	$players = $wpdb->get_results($query);
	

	$content .= "<form action='/ness/wp-content/themes/ness/player-save.php'><table id='playerlist'>";
	$content .= "<thead><tr><th class='hdrrow'>ID</th><th class='hdrrow'/>
					<th class='hdrrow'>Last Name</th>
					<th class='hdrrow'>First</th>
					<th class='hdrrow'>Position</th>";
	
	// toAllText() function is declared in nifty.js
	$content .= "<th class='hdrrow'>DOB</th>
				<th class='hdrrow'>Size</th>
			 	<th class='hdrrow'>Street</th>
			 	<th class='hdrrow'>City</th>
			 	<th class='hdrrow'>St</th>
			 	<th class='hdrrow'>Zip</th>
			 	<th class='hdrrow'>Day</th>
 			 	<th class='hdrrow'>Evening</th>
 			 	<th class='hdrrow'>OK</th>
 			 	<th class='hdrrow'>Email</th>
 			 	<th class='hdrrow'>OK</th>
 			 	<th class='hdrrow'>Em. Contact</th>
			 	<th class='hdrrow'>Relation</th>
			 	<th class='hdrrow'>Em. Phone</th><th/>";
	$content .= "</tr></thead><tbody>";
	$count = 0;
	foreach($players as $k=>$player){
		$id = $player->player_id;
		$last_reg = get_last_registration_season($id);
		if($seasonFilter!="" && $seasonFilter!=$last_reg) continue;
		
		$count++;
		$cls = ($count % 2)? 'oddrow' : 'evenrow';

		
		$upperPos = strtoupper($player->position);
		$upperSize = strtoupper($player->size);
		
		$phone_day = 'not available';
		if ($player->phone_day != NULL) {
			$phone_day = format_phone($player->phone_day);
		}
		if (!$player->ok2pub_ph && !isContributor()) {
			$phone_day = '<i>Withheld</i>';
		}
		
		$phone_eve = 'not available';
		if ($player->phone_eve != NULL) {
			$phone_eve = format_phone($player->phone_eve);
		}
		if (!$player->ok2pub_ph && !isContributor()) {
			$phone_eve = '<i>Withheld</i>';
		}
		
		$email = 'not available';
		if ($player->email != NULL) {
			$email = $player->email;
		}
		if (!$player->ok2pub_email && !isContributor()) {
			$email = '<i>Withheld</i>';
		}
		
		$phone_econtact = 'not available';
		if ($player->phone_contact != NULL) {
			$phone_econtact = format_phone($player->phone_contact);
		}
		if (!$player->ok2pub_ph && !isContributor()) {
			$phone_econtact = '<i>Withheld</i>';
		}
		
		$ok_ph = $player->ok2pub_ph? "yes" : "no";
		$ok_email = $player->ok2pub_email? "yes" : "no";
		
		
		
		if(current_user_can('edit_posts')){
			$content .= "<tr id='$id' onclick='editthis($id)'><td class='{$cls}'>$id</td>";	
		} else {
			$content .= "<tr><td class='{$cls}'>$id</td>";
		}
		$content .= "<td class='{$cls}'>($last_reg)</td><td nowrap='nowrap' class='{$cls}' name='name_last'>{$player->name_last}</td>
					<td class='{$cls}' name='name_first'>{$player->name_first}</td>
					<td class='{$cls}' name='position'>$upperPos</td>";

		$content .= "<td nowrap='nowrap' class='{$cls}' name='date_birth'>{$player->date_birth}</td>
							 <td nowrap='nowrap' class='{$cls}' name='size'>$upperSize</td>
							 <td nowrap='nowrap' class='{$cls}' name='addr1'>{$player->addr1}</td>
							 <td nowrap='nowrap' class='{$cls}' name='city'>{$player->city}</td>
 							 <td nowrap='nowrap' class='{$cls}' name='state'>{$player->state}</td>
 							 <td nowrap='nowrap' class='{$cls}' name='postal'>{$player->postal}</td>
 							 <td nowrap='nowrap' class='{$cls}' name='phone_day'>$phone_day</td>
 							 <td nowrap='nowrap' class='{$cls}' name='phone_eve'>$phone_eve</td>
 							 <td nowrap='nowrap' class='{$cls}' name='ok2pub_ph'>$ok_ph</td>
 							 <td nowrap='nowrap' class='{$cls}' name='email'>$email</td>
 							 <td nowrap='nowrap' class='{$cls}' name='ok2pub_email'>$ok_email</td>
 							 <td nowrap='nowrap' class='{$cls}' name='name_contact'>{$player->name_contact}</td>
							 <td nowrap='nowrap' class='{$cls}' name='rel_contact'>{$player->rel_contact}</td>
							 <td nowrap='nowrap' class='{$cls}' name='phone_contact'>$phone_econtact</td>";
					
		$content .= "</tr>";
	}
	$content .= '</tbody></table></form>
	<script type="text/javascript">';
	$content .= 
"
function chngPage(sel)
{
    window.location=sel.options[sel.selectedIndex].value;
}
var savedHtml = '';
var savedOnclick = '';
var edittingRow;
function editthis(id) {
  if (savedOnclick == ''){
	if (savedHtml == ''){
		edittingRow = jQuery('#'+id);
		savedHtml = edittingRow.html();
		savedOnclick = edittingRow[0].onclick;
		edittingRow[0].onclick = null;
		editRow(edittingRow);
	} else {
		alert('You can only edit one player at a time.');
	}
  } else {
    // this happens for the quit click event after the quitRow() call is done, so ignore
  	savedOnclick = '';
  }
}
function quitRow(){
	var rowid = edittingRow.attr('id');
	edittingRow.html(savedHtml);
	edittingRow[0].onclick = savedOnclick;
	savedHtml = '';
}
function newRow() {
	var first = true;
	var playerTable = jQuery('table#playerlist');
	// make a copy of the first tr in the tbody
	var newtr = jQuery('table#playerlist tbody tr:nth-child(1)').clone();
	newtr[0].onclick = null;
	newtr.attr('id','new');
	// insert the copy as a new tr
	jQuery('table#playerlist tbody tr:nth-child(1)').before(newtr);
    jQuery('td',newtr).each(function() {
    	var thisCell = jQuery(this);
    	if (first){
    		// the first cell is the player id cell, not editable
    		first = false;
    		thisCell.html('<input type=\"submit\" name=\"action\" value=\"Save\" /><input name=\"pid\" type=\"hidden\" value=\"new\"/>');
		} else {
    		if (thisCell.attr('name')){
    			// only named cells get input text boxes
	  			thisCell.html('<input name=\"' + thisCell.attr('name') + '\" type=\"text\" value=\"\" />');
	  		} else {
	  			thisCell.html('');
	  		}
	  	}
    });
}
function editRow(row) {
	var first = true;
	var pid = row.attr('id');
    jQuery('td',row).each(function() {
    	var thisCell = jQuery(this);
    	var inputVal = thisCell.html() == 'not available'? '' : thisCell.html();
    	if (first){
    		// the first cell is the player id cell, not editable, so it gets the buttons...
    		first = false;
    		var buttons = '<input type=\"submit\" name=\"action\" value=\"Save\" />' 
    					+ '<input type=\"button\" value=\"Quit\" onclick=\"quitRow()\" />'";

	if (isAdministrator()){
		$content .= "
    					+ '<input type=\"submit\" name=\"action\" value=\"X\" />'";
	}
 		
	$content .= "
	   					+ '<input name=\"pid\" type=\"hidden\" value=\"' + inputVal + '\"/>';
    		thisCell.html(buttons);
    	} else {
    		if (thisCell.attr('name')){
	  			thisCell.html('<input name=\"' + thisCell.attr('name') + '\" type=\"text\" value=\"' + inputVal + '\" />');
	  		}
	  	}
    });
}
</script>";
	
	if(current_user_can('edit_posts')){
		$filter.="Season: <select onChange='chngPage(this);'><option value='#'></option>";
		$query = "SELECT distinct(season) as season FROM {$wpdb->prefix}teams order by season desc";
		$seasons = $wpdb->get_results($query);
		
		foreach ($seasons as $season) {
			$filter.="<option value='player-data-dump?season=" . $season->season . "'>" . $season->season . "</option>";
		}
	    $filter.="</select><br/>";
		
		
		$toprow = "<table style='padding:0;'><tr><td align='left'><input type='button' value='New Player' onclick='newRow()' /></td>
			<td align='center' width='20%' style='color:#669;' >(Player Count = $count)</td></tr></table>";
	} else {
		$toprow = "<table style='padding:0;'><tr><td align='center' width='20%' style='color:#669;' >(Player Count = $count)</td></tr></table>";
	}
	return "<div id='teamdiv' align='center'>" . $filter . $toprow . $content . "</div>";
 } else {
	$content .= "<h1>You are not authorized to view this page!</h1>";
	return $content;
 }
}
 
?>