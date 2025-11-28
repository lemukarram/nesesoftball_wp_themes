/* 
 * Put Hank Aaron back in the draft
 */

/* localhost 
update ness_registrations 
set team_id = NULL 
where season = '2020S'
and player_id in (582, 583, 584);
/* 

/* PROD
update ness_registrations 
set team_id = NULL 
where season = '2020S'
and player_id in (97, 633, 638)
or player_id > 648;
*/

/* PROD
update ness_registrations 
set team_id = NULL 
where season = '2020S'
and is_new = 1;
*/

update ness_drafts 
set player_id = NULL
where season = '2020S';