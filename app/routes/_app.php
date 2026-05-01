<?php

app()->get('/', 'AppController@index');
app()->get('/reports', 'AppController@reports');
app()->get('/indicators', 'AppController@indicators');
app()->get('/establishments', 'AppController@establishments');
app()->get('/equipaments', 'AppController@equipaments');