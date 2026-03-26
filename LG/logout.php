<?php

//logout.php

include('config.php');

//Reset OAuth access token
$google_client->revokeToken();

//Destroy entire session data.
session_destroy();

//redirect page to index.php
$google_client->setRedirectUri('http://localhost:3000/index.php ');

?>