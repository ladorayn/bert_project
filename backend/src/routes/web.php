<?php
use Illuminate\Http\Request;

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

Route::group([
    'middleware' => 'lang.auth'
], function ($router) {


        $router->get('/', 'IndexController@index');
        //$router->get('/xxe4kjhkj','IndexController@checkPostMaxSize');

        $router->get('/version', function () use ($router) {
            return $router->app->version();
        });
        // $router->get('/coba','ExampleController@index');
        // $router->post('/coba','ExampleController@indexPost');

        $router->post('/store-session', 'StoreSessionController@index');
        $router->post('/destroy-session', 'StoreSessionController@destroy');

        Route::group([
            'prefix' => 'auth'

        ], function ($router) {

            Route::post('login', 'AuthController@login');
            Route::post('register', 'AuthController@register');
            Route::post('reset-password', 'AuthController@resetPassword');
            Route::post('change-password', 'AuthController@changePassword');
            // Route::post('refresh', 'AuthController@refresh');

            Route::get('provinsi', 'DaerahController@getProvinsi');
            Route::get('kota', 'DaerahController@getKota');
            Route::get('kecamatan', 'DaerahController@getKecamatan');
            Route::get('kelurahan', 'DaerahController@getKelurahan');
            Route::get('tps', 'DaerahController@getTps');
            Route::get('suara', 'DaerahController@getSuara');

        });

        Route::group([
            'middleware' => 'jwt.scheduler'
        ], function ($router) {
            Route::get('/get-article', 'ArticleController@select');
            Route::get('/get-banner', 'BannerController@select');
            Route::get('/banners', 'BannerController@index');
            Route::get('/get-community', 'CommunityController@select');
            Route::get('/get-user/detail/{user_id}', 'UserController@detailUser');

            Route::get('/get-campaign-user', 'CampaignUserController@indexApi');
            Route::get('/get-user', 'UserController@indexApi');
            Route::get('/expired', 'UserController@expPoint');

            Route::get('/pointers-of-month/public', 'PointersOfMonthController@getPublicPointers');
            Route::get('/information-events/public', 'InformationEventsController@publicEvents');
            Route::get('/information-events/test', 'InformationEventsController@test');

        });


        Route::group([
            'middleware' => 'jwt.apidashboard'
        ], function ($router) {
            Route::get('/me', 'DashboardController@profile');

            /**
             * roles
             */
            Route::group([
                'prefix' => 'role'

            ], function ($router) {

                Route::get('/', 'RoleController@index');
                Route::get('/download-template', 'RoleController@downloadTemplate');
                Route::post('/create', 'RoleController@storeMatrix');
                Route::post('/upload', 'RoleController@upload');
                Route::get('/detail/{role_id}', 'RoleController@detail');
                Route::patch('/update/{role_id}', 'RoleController@updateMatrix');
                Route::delete('/delete/{role_id}', 'RoleController@destroy');

            });

            /**
             * permission
             */
            Route::group([
                'prefix' => 'permission'

            ], function ($router) {

                Route::get('/', 'PermissionController@index');
                Route::get('/download-template', 'PermissionController@downloadTemplate');
                Route::post('/create', 'PermissionController@store');
                Route::post('/upload', 'PermissionController@upload');
                Route::get('/detail/{permission_id}', 'PermissionController@detail');
                Route::patch('/update/{permission_id}', 'PermissionController@update');
                Route::delete('/delete/{permission_id}', 'PermissionController@destroy');

            });

            /**
             * permission role
             */
            Route::group([
                'prefix' => 'permission-role'

            ], function ($router) {

                Route::get('/', 'PermissionRoleController@index');
                Route::post('/create', 'PermissionRoleController@store');
                Route::get('/detail/{permission_role_id}', 'PermissionRoleController@detail');
                Route::patch('/update/{permission_role_id}', 'PermissionRoleController@update');
                Route::delete('/delete/{permission_role_id}', 'PermissionRoleController@destroy');

            });

            /**
             * user
             */
            Route::group([
                'prefix' => 'pengguna'

            ], function ($router) {
                Route::get('/', 'UserController@index');
                Route::get('/kol', 'UserController@kol');
                Route::post('/create', 'UserController@store');
                Route::get('/detail/{user_id}', 'UserController@detail');
                Route::post('/update/{user_id}', 'UserController@update');
                
                // New section-specific update endpoints
                Route::post('/update-profile/{user_id}', 'UserController@updateProfile');
                Route::post('/update-basic-info/{user_id}', 'UserController@updateBasicInfo');
                Route::post('/update-privacy/{user_id}', 'UserController@updatePrivacy');
                Route::post('/update-additional-info/{user_id}', 'UserController@updateAdditionalInfo');
                Route::post('/update-social-media/{user_id}', 'UserController@updateSocialMedia');
                
                Route::patch('/update-status/{user_id}', 'UserController@updateStatus');
                Route::delete('/delete/{user_id}', 'UserController@destroy');
                Route::post('change-password', 'UserController@changePassword');
                Route::post('/upload', 'UserController@upload');
                Route::get('/download-template', 'UserController@downloadTemplate');
                Route::get('logout', 'AuthController@logout');
                Route::post('/reset-point', 'UserController@resetPoint');
                Route::get('/get-token', 'UserController@getToken');
                Route::get('/check-reg/{user_id}', 'UserController@checkReg');

            });

            /**
             * Article
             */

            Route::group([
                'prefix' => 'master-article'
            ], function ($router) {
                Route::get('/', 'ArticleController@index');
                Route::get('/detail/{article_id}', 'ArticleController@detail');
                Route::post('/create', 'ArticleController@store');
                Route::post('/update/{article_id}', 'ArticleController@update');
                Route::delete('/delete/{article_id}', 'ArticleController@destroy');
                Route::get('/download-template', 'ArticleController@downloadTemplate');
                Route::post('/upload', 'ArticleController@upload');
            });

            /**
             * Banner
             */
            Route::group([
                'prefix' => 'master-banner'
            ], function ($router) {
                Route::get('/', 'BannerController@index');
                Route::get('/detail/{banner_id}', 'BannerController@detail');
                Route::post('/create', 'BannerController@store');
                Route::post('/update/{banner_id}', 'BannerController@update');
                Route::delete('/delete/{banner_id}', 'BannerController@destroy');
                Route::get('/download-template', 'BannerController@downloadTemplate');
                Route::post('/upload', 'BannerController@upload');
            });

            /**
             * Pointers of Month
             */
            Route::group([
                'prefix' => 'pointers-of-month'
            ], function ($router) {
                Route::get('/', 'PointersOfMonthController@index');
                Route::get('/detail/{pointer_id}', 'PointersOfMonthController@detail');
                Route::get('/select', 'PointersOfMonthController@select');
                Route::get('/current', 'PointersOfMonthController@getCurrentPointer');
                Route::get('/users', 'PointersOfMonthController@getUsers');
                Route::post('/create', 'PointersOfMonthController@store');
                Route::post('/update/{pointer_id}', 'PointersOfMonthController@update');
                Route::delete('/delete/{pointer_id}', 'PointersOfMonthController@destroy');
            });

            /**
             * Information Events
             */
            Route::group([
                'prefix' => 'information-events'
            ], function ($router) {
                Route::get('/', 'InformationEventsController@index');
                Route::get('/detail/{event_id}', 'InformationEventsController@show');
                Route::post('/create', 'InformationEventsController@store');
                Route::post('/update/{event_id}', 'InformationEventsController@update');
                Route::delete('/delete/{event_id}', 'InformationEventsController@destroy');
            });

            /**
             * Event
             */
            Route::group([
                'prefix' => 'master-event'
            ], function ($router) {
                Route::get('/', 'EventController@index');
                Route::get('/detail/{event_id}', 'EventController@detail');
                Route::post('/create', 'EventController@store');
                Route::post('/update/{event_id}', 'EventController@update');
                Route::delete('/delete/{event_id}', 'EventController@destroy');
                Route::get('/select', 'EventController@select');
                // Route::get('/download-template', 'EventController@downloadTemplate');
                // Route::post('/upload', 'EventController@upload');
            });

            /**
             * Event Type
             */
            Route::group([
                'prefix' => 'event-type'
            ], function ($router) {
                Route::get('/', 'EventTypeController@index');
                Route::get('/detail/{event_type_id}', 'EventTypeController@detail');
                Route::post('/create', 'EventTypeController@store');
                Route::post('/update/{event_type_id}', 'EventTypeController@update');
                Route::delete('/delete/{event_type_id}', 'EventTypeController@destroy');
                // Route::get('/download-template', 'EventTypeController@downloadTemplate');
                // Route::post('/upload', 'EventTypeController@upload');
            });

            /**
             * Event Form
             */
            Route::group([
                'prefix' => 'event-form'
            ], function ($router) {
                Route::get('/', 'EventFormController@index');
                Route::get('/select', 'EventFormController@select');
                Route::get('/detail/{event_form_id}', 'EventFormController@detail');
                Route::post('/create', 'EventFormController@store');
                Route::post('/update/{event_form_id}', 'EventFormController@update');
                Route::post('/validate', 'EventFormController@approve');
                Route::post('/reject', 'EventFormController@reject');
                // Route::delete('/delete/{event_form_id}', 'EventFormController@destroy');
            });

            /**
             * WA Group
             */
            Route::group([
                'prefix' => 'master-wa-group'
            ], function ($router) {
                Route::get('/', 'WaGroupController@index');
                Route::get('/get-wa-group', 'WaGroupController@select');
                Route::get('/detail/{wa_group_id}', 'WaGroupController@detail');
                Route::post('/create', 'WaGroupController@store');
                Route::post('/update/{wa_group_id}', 'WaGroupController@update');
                Route::delete('/delete/{wa_group_id}', 'WaGroupController@destroy');
            });

            /**
             * Produk
             */
            Route::group([
                'prefix' => 'master-produk'
            ], function ($router) {
                Route::get('/', 'ProdukController@index');
                Route::get('/detail/{produk_id}', 'ProdukController@detail');
                Route::post('/create', 'ProdukController@store');
                Route::post('/update/{produk_id}', 'ProdukController@update');
                Route::delete('/delete/{produk_id}', 'ProdukController@destroy');
                Route::get('/get-produk', 'ProdukController@select');
            });

            /**
             * Redeem Produk
             */
            Route::group([
                'prefix' => 'redeem-produk'
            ], function ($router) {
                Route::get('/', 'RedeemProdukController@index');
                Route::get('/detail/{redeem_produk_id}', 'RedeemProdukController@detail');
                Route::post('/create', 'RedeemProdukController@store');
                Route::post('/update/{redeem_produk_id}', 'RedeemProdukController@update');
                Route::post('/validate', 'RedeemProdukController@approve');
                Route::post('/reject', 'RedeemProdukController@reject');
                Route::get('/select', 'RedeemProdukController@select');
                // Route::delete('/delete/{redeem_produk_id}', 'RedeemProdukController@destroy');
            });

            /**
             * Community
             */
            Route::group([
                'prefix' => 'community'
            ], function ($router) {
                Route::get('/', 'CommunityController@index');
                Route::get('/detail/{community_id}', 'CommunityController@detail');
                Route::post('/create', 'CommunityController@store');
                Route::post('/update/{community_id}', 'CommunityController@update');
                Route::delete('/delete/{community_id}', 'CommunityController@destroy');
            });

            /**
             * Setting
             */
            Route::group([
                'prefix' => 'setting'
            ], function ($router) {
                Route::get('/', 'SettingController@index');
                Route::get('/detail/{setting_id}', 'SettingController@detail');
                Route::post('/create', 'SettingController@store');
                Route::post('/update/{setting_id}', 'SettingController@update');
                // Route::delete('/delete/{setting_id}', 'SettingController@destroy');
            });

            /**
             * Campaign
             */
            Route::group([
                'prefix' => 'campaign'
            ], function ($router) {
                Route::get('/', 'CampaignController@index');
                Route::get('/select', 'CampaignController@select');
                Route::get('/detail/{campaign_id}', 'CampaignController@detail');
                Route::get('/detail-user/{campaign_id}', 'CampaignController@detailUser');
                Route::post('/create', 'CampaignController@store');
                Route::post('/update/{campaign_id}', 'CampaignController@update');
                Route::delete('/delete/{campaign_id}', 'CampaignController@destroy');

                Route::post('/update-add/{campaign_id}', 'CampaignController@updateNew');
                Route::post('/update-status-open/{campaign_id}', 'CampaignController@updateStatusOpen');
                Route::post('/update-status-close/{campaign_id}', 'CampaignController@updateStatusClose');
                Route::post('/update-status-finish/{campaign_id}', 'CampaignController@updateStatusFinish');
            });

            /**
             * Campaign User
             */
            Route::group([
                'prefix' => 'campaign-user'
            ], function ($router) {
                Route::get('/', 'CampaignUserController@index');
                Route::get('/select', 'CampaignUserController@select');
                Route::get('/detail/{campaign_id}', 'CampaignUserController@detail');
                Route::post('/create', 'CampaignUserController@store');
                Route::post('/update-storyline/{campaign_user_id}', 'CampaignUserController@updateStoryline');
                Route::post('/update/{campaign_user_id}', 'CampaignUserController@update');
                Route::post('/update-revisi/{campaign_user_id}', 'CampaignUserController@updateRevisi');
                Route::post('/update-bukti-tayang/{campaign_user_id}', 'CampaignUserController@updateBuktiTayang');
                Route::post('/update-insight/{campaign_user_id}', 'CampaignUserController@updateInsight');
                Route::post('/update-status', 'CampaignUserController@updateStatus');
                Route::get('/download-file/{file_id}', 'CampaignUserController@downloadFile');

                // Route::delete('/delete/{campaign_id}', 'CampaignController@destroy');
            });

            /**
             * Campaign Question
             */
            Route::group([
                'prefix' => 'campaign-question'
            ], function ($router) {
                Route::get('/select', 'CampaignQuestionController@select');
                // Route::delete('/delete/{campaign_id}', 'CampaignController@destroy');
            });

            /**
             * Kota
             */
            Route::group([
                'prefix' => 'master-kota'
            ], function ($router) {
                Route::get('/province', 'MasterKotaController@province');
                Route::get('/city/{province}', 'MasterKotaController@city');
                Route::get('/kecamatan/{city}', 'MasterKotaController@kecamatan');
            });

            /**
             * Campaign Question
             */
            Route::group([
                'prefix' => 'master-personal'
            ], function ($router) {
                Route::get('/', 'MasterPersonalController@index');
                // Route::delete('/delete/{campaign_id}', 'CampaignController@destroy');
            });


            /**
             * Daerah
             */
            Route::group([
                'prefix' => 'daerah'
            ], function ($router) {
                // Route::get('/', 'MasterPersonalController@index');
                Route::get('/select-provinsi', 'DaerahController@selectProvinsi');
                Route::get('/select-kota/{kode_provinsi}', 'DaerahController@selectKota');
                Route::get('/select-kecamatan/{kode_kota}', 'DaerahController@selectKecamatan');
                Route::get('/select-kelurahan/{kode_kecamatan}', 'DaerahController@selectKelurahan');
            });






        });

});
