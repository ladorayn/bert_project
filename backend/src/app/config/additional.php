<?php

return [ 

    'name' 		=> env('APP_NAME','LINC API Dashboard'), 
	'debug'		=> env('APP_DEBUG', false),
    'url' 		=> env('APP_URL', 'http://localhost:8000'),

    'timezone'	=> env('APP_TIMEZONE', 'Asia/Jakarta'),
    'bca_endpoint'	=> env('BCA_ENDPOINT', 'http://localhost:8000'),
    'dashboard_endpoint'	=> env('DASHBOARD_ENDPOINT', 'http://localhost:8000'),

];
