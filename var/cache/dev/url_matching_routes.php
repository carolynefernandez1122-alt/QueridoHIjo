<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/blog/search' => [[['_route' => 'app_blog_search', '_controller' => 'App\\Controller\\BlogController::search'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/admin/admins' => [[['_route' => 'admin_admins', '_controller' => 'App\\Controller\\Admin\\AdminController::index'], null, null, null, false, false, null]],
        '/admin/admins/create' => [[['_route' => 'admin_admin_create', '_controller' => 'App\\Controller\\Admin\\AdminController::create'], null, null, null, false, false, null]],
        '/admin' => [[['_route' => 'admin_dashboard', '_controller' => 'App\\Controller\\Admin\\AdminDashboardController::index'], null, null, null, false, false, null]],
        '/admin/administrators' => [[['_route' => 'admin_administrators', '_controller' => 'App\\Controller\\Admin\\AdminDashboardController::administrators'], null, null, null, false, false, null]],
        '/admin/login' => [[['_route' => 'admin_login', '_controller' => 'App\\Controller\\Admin\\AdminSecurityController::login'], null, null, null, false, false, null]],
        '/admin/logout' => [[['_route' => 'admin_logout', '_controller' => 'App\\Controller\\Admin\\AdminSecurityController::logout'], null, null, null, false, false, null]],
        '/admin/blog' => [[['_route' => 'admin_blog_list', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::index'], null, null, null, false, false, null]],
        '/admin/blog/create' => [[['_route' => 'admin_blog_create', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::create'], null, null, null, false, false, null]],
        '/admin/caregivers' => [[['_route' => 'admin_caregivers', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::index'], null, null, null, false, false, null]],
        '/admin/families' => [[['_route' => 'admin_families', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::index'], null, null, null, false, false, null]],
        '/admin/seguros' => [[['_route' => 'admin_insurances', '_controller' => 'App\\Controller\\Admin\\InsuranceAdminController::index'], null, null, null, false, false, null]],
        '/admin/messages' => [[['_route' => 'admin_messages', '_controller' => 'App\\Controller\\Admin\\MessageAdminController::index'], null, null, null, false, false, null]],
        '/admin/payments' => [[['_route' => 'admin_payments', '_controller' => 'App\\Controller\\Admin\\PaymentAdminController::index'], null, null, null, false, false, null]],
        '/admin/config' => [[['_route' => 'admin_config', '_controller' => 'App\\Controller\\Admin\\SiteConfigAdminController::index'], null, null, null, false, false, null]],
        '/admin/config/create' => [[['_route' => 'admin_config_create', '_controller' => 'App\\Controller\\Admin\\SiteConfigAdminController::create'], null, null, null, false, false, null]],
        '/admin/testimonials' => [[['_route' => 'admin_testimonials_list', '_controller' => 'App\\Controller\\Admin\\TestimonialAdminController::list'], null, null, null, false, false, null]],
        '/admin/work-schedules' => [[['_route' => 'admin_work_schedules', '_controller' => 'App\\Controller\\Admin\\WorkScheduleAdminController::index'], null, null, null, false, false, null]],
        '/admin/live-in-payments' => [[['_route' => 'admin_live_in_payments', '_controller' => 'App\\Controller\\AdminPaymentController::liveInPayments'], null, null, null, false, false, null]],
        '/api/blog/telegram/webhook' => [[['_route' => 'api_blog_telegram_webhook', '_controller' => 'App\\Controller\\BlogApiController::telegramWebhook'], null, ['POST' => 0], null, false, false, null]],
        '/blog' => [[['_route' => 'app_blog_index', '_controller' => 'App\\Controller\\BlogController::index'], null, null, null, false, false, null]],
        '/cuidador/dashboard' => [[['_route' => 'app_caregiver_dashboard', '_controller' => 'App\\Controller\\CaregiverDashboardController::index'], null, null, null, false, false, null]],
        '/cuidador/dashboard/perfil' => [[['_route' => 'app_caregiver_profile', '_controller' => 'App\\Controller\\CaregiverDashboardController::profile'], null, null, null, false, false, null]],
        '/cuidador/dashboard/disponibilidad' => [[['_route' => 'app_caregiver_availability', '_controller' => 'App\\Controller\\CaregiverDashboardController::availability'], null, null, null, false, false, null]],
        '/cuidador/dashboard/reservas' => [[['_route' => 'app_caregiver_bookings', '_controller' => 'App\\Controller\\CaregiverDashboardController::bookings'], null, null, null, false, false, null]],
        '/cuidador/dashboard/certificaciones' => [[['_route' => 'app_caregiver_certifications', '_controller' => 'App\\Controller\\CaregiverDashboardController::certifications'], null, null, null, false, false, null]],
        '/cuidador/dashboard/seguro' => [[['_route' => 'app_caregiver_insurance', '_controller' => 'App\\Controller\\CaregiverDashboardController::insurance'], null, null, null, false, false, null]],
        '/cuidador/dashboard/identidad' => [[['_route' => 'app_caregiver_identity', '_controller' => 'App\\Controller\\CaregiverDashboardController::identity'], null, null, null, false, false, null]],
        '/cuidador/dashboard/ajustes' => [[['_route' => 'app_caregiver_settings', '_controller' => 'App\\Controller\\CaregiverDashboardController::settings'], null, null, null, false, false, null]],
        '/cuidador/dashboard/familias' => [[['_route' => 'app_caregiver_families', '_controller' => 'App\\Controller\\CaregiverDashboardController::families'], null, null, null, false, false, null]],
        '/api/caregiver/availability' => [[['_route' => 'api_caregiver_update_availability', '_controller' => 'App\\Controller\\CaregiverDashboardController::updateAvailability'], null, ['PUT' => 0], null, false, false, null]],
        '/api/caregiver/profile/personal' => [[['_route' => 'api_caregiver_update_personal', '_controller' => 'App\\Controller\\CaregiverDashboardController::updatePersonalInfo'], null, ['PUT' => 0], null, false, false, null]],
        '/api/caregiver/profile-picture' => [[['_route' => 'api_caregiver_upload_profile_picture', '_controller' => 'App\\Controller\\CaregiverDashboardController::uploadProfilePicture'], null, ['POST' => 0], null, false, false, null]],
        '/api/caregiver/profile/professional' => [[['_route' => 'api_caregiver_update_professional', '_controller' => 'App\\Controller\\CaregiverDashboardController::updateProfessionalInfo'], null, ['PUT' => 0], null, false, false, null]],
        '/api/caregiver/certifications' => [
            [['_route' => 'api_caregiver_add_certification', '_controller' => 'App\\Controller\\CaregiverDashboardController::addCertification'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_caregiver_remove_certification', '_controller' => 'App\\Controller\\CaregiverDashboardController::removeCertification'], null, ['DELETE' => 0], null, false, false, null],
        ],
        '/api/caregiver/certifications/view' => [[['_route' => 'api_caregiver_view_certification', '_controller' => 'App\\Controller\\CaregiverDashboardController::viewCertification'], null, ['GET' => 0], null, false, false, null]],
        '/api/caregiver/identity-verification' => [[['_route' => 'api_caregiver_identity_verification', '_controller' => 'App\\Controller\\CaregiverDashboardController::submitIdentityVerification'], null, ['POST' => 0], null, false, false, null]],
        '/api/caregiver/delete-account' => [[['_route' => 'api_caregiver_delete_account', '_controller' => 'App\\Controller\\CaregiverDashboardController::deleteAccount'], null, ['DELETE' => 0], null, false, false, null]],
        '/api/caregiver/insurance' => [
            [['_route' => 'api_caregiver_upload_insurance', '_controller' => 'App\\Controller\\CaregiverDashboardController::uploadInsurance'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_caregiver_delete_insurance', '_controller' => 'App\\Controller\\CaregiverDashboardController::deleteInsurance'], null, ['DELETE' => 0], null, false, false, null],
        ],
        '/api/caregiver/insurance/view' => [[['_route' => 'api_caregiver_view_insurance', '_controller' => 'App\\Controller\\CaregiverDashboardController::viewInsurance'], null, ['GET' => 0], null, false, false, null]],
        '/api/caregiver/identity-document' => [
            [['_route' => 'api_caregiver_upload_identity', '_controller' => 'App\\Controller\\CaregiverDashboardController::uploadIdentityDocument'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_caregiver_delete_identity', '_controller' => 'App\\Controller\\CaregiverDashboardController::deleteIdentityDocument'], null, ['DELETE' => 0], null, false, false, null],
        ],
        '/api/caregiver/identity-document/view' => [[['_route' => 'api_caregiver_view_identity', '_controller' => 'App\\Controller\\CaregiverDashboardController::viewIdentityDocument'], null, ['GET' => 0], null, false, false, null]],
        '/cuidador/dashboard/pagos' => [[['_route' => 'app_caregiver_payments', '_controller' => 'App\\Controller\\CaregiverDashboardController::payments'], null, null, null, false, false, null]],
        '/api/caregiver/banking-info' => [[['_route' => 'api_caregiver_banking_info', '_controller' => 'App\\Controller\\CaregiverDashboardController::saveBankingInfo'], null, ['POST' => 0], null, false, false, null]],
        '/api/caregiver/work-mode' => [[['_route' => 'api_caregiver_work_mode', '_controller' => 'App\\Controller\\CaregiverDashboardController::updateWorkMode'], null, ['POST' => 0], null, false, false, null]],
        '/family/dashboard' => [[['_route' => 'app_family_dashboard', '_controller' => 'App\\Controller\\FamilyDashboardController::index'], null, null, null, false, false, null]],
        '/api/caregivers' => [[['_route' => 'api_caregivers_search', '_controller' => 'App\\Controller\\FamilyDashboardController::searchCaregivers'], null, ['GET' => 0], null, false, false, null]],
        '/familia/horarios' => [[['_route' => 'app_family_schedule', '_controller' => 'App\\Controller\\FamilyDashboardController::schedule'], null, null, null, false, false, null]],
        '/familia/servicios' => [[['_route' => 'app_family_services', '_controller' => 'App\\Controller\\FamilyDashboardController::services'], null, null, null, false, false, null]],
        '/family/cuidadores' => [[['_route' => 'app_family_caregivers', '_controller' => 'App\\Controller\\FamilyDashboardController::caregivers'], null, null, null, false, false, null]],
        '/api/family/desired-services' => [[['_route' => 'api_family_desired_services', '_controller' => 'App\\Controller\\FamilyDashboardController::updateDesiredServices'], null, ['PUT' => 0], null, false, false, null]],
        '/api/family/desired-schedule' => [[['_route' => 'api_family_desired_schedule', '_controller' => 'App\\Controller\\FamilyDashboardController::updateDesiredSchedule'], null, ['PUT' => 0], null, false, false, null]],
        '/familia/perfil' => [[['_route' => 'app_family_profile', '_controller' => 'App\\Controller\\FamilyDashboardController::profile'], null, null, null, false, false, null]],
        '/api/family/personal-info' => [[['_route' => 'api_family_personal_info', '_controller' => 'App\\Controller\\FamilyDashboardController::updatePersonalInfo'], null, ['POST' => 0], null, false, false, null]],
        '/api/family/needs-info' => [[['_route' => 'api_family_needs_info', '_controller' => 'App\\Controller\\FamilyDashboardController::updateNeedsInfo'], null, ['POST' => 0], null, false, false, null]],
        '/familia/pagos' => [[['_route' => 'app_family_payments', '_controller' => 'App\\Controller\\FamilyDashboardController::payments'], null, null, null, false, false, null]],
        '/api/reviews/create' => [[['_route' => 'api_review_create', '_controller' => 'App\\Controller\\FamilyDashboardController::createReview'], null, ['POST' => 0], null, false, false, null]],
        '/dejar-testimonio' => [[['_route' => 'app_testimonial_form', '_controller' => 'App\\Controller\\FamilyDashboardController::testimonialForm'], null, null, null, false, false, null]],
        '/familia/identidad' => [[['_route' => 'app_family_identity', '_controller' => 'App\\Controller\\FamilyDashboardController::identity'], null, null, null, false, false, null]],
        '/api/family/identity-document' => [
            [['_route' => 'api_family_upload_identity', '_controller' => 'App\\Controller\\FamilyDashboardController::uploadIdentityDocument'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'api_family_delete_identity', '_controller' => 'App\\Controller\\FamilyDashboardController::deleteIdentityDocument'], null, ['DELETE' => 0], null, false, false, null],
        ],
        '/api/family/identity-document/view' => [[['_route' => 'api_family_view_identity', '_controller' => 'App\\Controller\\FamilyDashboardController::viewIdentityDocument'], null, ['GET' => 0], null, false, false, null]],
        '/api/testimonials/submit' => [[['_route' => 'api_testimonial_submit', '_controller' => 'App\\Controller\\FamilyDashboardController::submitTestimonial'], null, ['POST' => 0], null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/contact' => [[['_route' => 'app_contact', '_controller' => 'App\\Controller\\HomeController::contact'], null, ['POST' => 0], null, false, false, null]],
        '/terminos-y-condiciones' => [[['_route' => 'app_terms', '_controller' => 'App\\Controller\\LegalController::terms'], null, null, null, false, false, null]],
        '/cuidador/mensajes' => [[['_route' => 'app_caregiver_messages', '_controller' => 'App\\Controller\\MessageController::caregiverMessages'], null, null, null, false, false, null]],
        '/family/mensajes' => [[['_route' => 'app_family_messages', '_controller' => 'App\\Controller\\MessageController::familyMessages'], null, null, null, false, false, null]],
        '/api/messages/send' => [[['_route' => 'api_send_message', '_controller' => 'App\\Controller\\MessageController::sendMessage'], null, ['POST' => 0], null, false, false, null]],
        '/olvide-contrasena' => [[['_route' => 'app_forgot_password', '_controller' => 'App\\Controller\\PasswordResetController::request'], null, null, null, false, false, null]],
        '/api/payment/create-checkout-session' => [[['_route' => 'api_payment_create_checkout', '_controller' => 'App\\Controller\\PaymentController::createCheckoutSession'], null, ['POST' => 0], null, false, false, null]],
        '/paiement/success' => [[['_route' => 'app_payment_success', '_controller' => 'App\\Controller\\PaymentController::success'], null, null, null, false, false, null]],
        '/paiement/cancel' => [[['_route' => 'app_payment_cancel', '_controller' => 'App\\Controller\\PaymentController::cancel'], null, null, null, false, false, null]],
        '/registro' => [[['_route' => 'app_register_choice', '_controller' => 'App\\Controller\\RegistrationController::choice'], null, null, null, false, false, null]],
        '/registro/familia/paso-1' => [[['_route' => 'app_register_family_step1', '_controller' => 'App\\Controller\\RegistrationController::familyStep1'], null, null, null, false, false, null]],
        '/registro/familia/paso-2' => [[['_route' => 'app_register_family_step2', '_controller' => 'App\\Controller\\RegistrationController::familyStep2'], null, null, null, false, false, null]],
        '/registro/familia/paso-3' => [[['_route' => 'app_register_family_step3', '_controller' => 'App\\Controller\\RegistrationController::familyStep3'], null, null, null, false, false, null]],
        '/registro/cuidador/paso-1' => [[['_route' => 'app_register_caregiver_step1', '_controller' => 'App\\Controller\\RegistrationController::caregiverStep1'], null, null, null, false, false, null]],
        '/registro/cuidador/paso-2' => [[['_route' => 'app_register_caregiver_step2', '_controller' => 'App\\Controller\\RegistrationController::caregiverStep2'], null, null, null, false, false, null]],
        '/registro/cuidador/paso-3' => [[['_route' => 'app_register_caregiver_step3', '_controller' => 'App\\Controller\\RegistrationController::caregiverStep3'], null, null, null, false, false, null]],
        '/iniciar-sesion' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/cerrar-sesion' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/return-to-admin' => [[['_route' => 'app_return_to_admin', '_controller' => 'App\\Controller\\SecurityController::returnToAdmin'], null, null, null, false, false, null]],
        '/switch-user' => [[['_route' => 'app_switch_user', '_controller' => 'App\\Controller\\SecurityController::switchUser'], null, null, null, false, false, null]],
        '/sitemap.xml' => [[['_route' => 'app_sitemap', '_controller' => 'App\\Controller\\SitemapController::sitemap'], null, ['GET' => 0], null, false, false, null]],
        '/webhook/stripe' => [[['_route' => 'stripe_webhook', '_controller' => 'App\\Controller\\StripeWebhookController::handleWebhook'], null, ['POST' => 0], null, false, false, null]],
        '/api/work-schedule/propose' => [[['_route' => 'api_work_schedule_propose', '_controller' => 'App\\Controller\\WorkScheduleController::proposeSchedule'], null, ['POST' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/blog/(?'
                    .'|preview/([^/]++)(*:32)'
                    .'|([^/]++)(?'
                        .'|/([^/]++)(*:59)'
                        .'|(*:66)'
                    .')'
                .')'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:106)'
                    .'|wdt/([^/]++)(*:126)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:168)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:205)'
                                .'|router(*:219)'
                                .'|exception(?'
                                    .'|(*:239)'
                                    .'|\\.css(*:252)'
                                .')'
                            .')'
                            .'|(*:262)'
                        .')'
                    .')'
                .')'
                .'|/a(?'
                    .'|dmin/(?'
                        .'|admins/(?'
                            .'|(\\d+)(*:301)'
                            .'|([^/]++)/(?'
                                .'|edit(*:325)'
                                .'|toggle\\-active(*:347)'
                                .'|delete(*:361)'
                            .')'
                        .')'
                        .'|blog/(?'
                            .'|(\\d+)(*:384)'
                            .'|(\\d+)/edit(*:402)'
                            .'|(\\d+)/delete(*:422)'
                            .'|(\\d+)/publish(*:443)'
                            .'|(\\d+)/unpublish(*:466)'
                        .')'
                        .'|c(?'
                            .'|aregivers/(?'
                                .'|(\\d+)(*:497)'
                                .'|([^/]++)/(?'
                                    .'|toggle\\-(?'
                                        .'|verified(*:536)'
                                        .'|email\\-verified(*:559)'
                                    .')'
                                    .'|delete(*:574)'
                                    .'|clean\\-availability(*:601)'
                                    .'|identity\\-document(*:627)'
                                    .'|login\\-as(*:644)'
                                .')'
                            .')'
                            .'|onfig/(?'
                                .'|(\\d+)(*:668)'
                                .'|([^/]++)/(?'
                                    .'|edit(*:692)'
                                    .'|delete(*:706)'
                                .')'
                            .')'
                        .')'
                        .'|families/(?'
                            .'|(\\d+)(*:734)'
                            .'|([^/]++)/(?'
                                .'|toggle\\-(?'
                                    .'|verified(*:773)'
                                    .'|email\\-verified(*:796)'
                                .')'
                                .'|delete(*:811)'
                                .'|identity\\-document(*:837)'
                                .'|login\\-as(*:854)'
                            .')'
                        .')'
                        .'|seguros/([^/]++)/(?'
                            .'|v(?'
                                .'|erify(*:893)'
                                .'|iew\\-certificate(*:917)'
                            .')'
                            .'|reject(*:932)'
                            .'|file(*:944)'
                        .')'
                        .'|messages/(?'
                            .'|(\\d+)(*:970)'
                            .'|([^/]++)/delete(*:993)'
                        .')'
                        .'|payments/([^/]++)(?'
                            .'|(*:1022)'
                            .'|/(?'
                                .'|mark\\-transferred(*:1052)'
                                .'|banking\\-info(*:1074)'
                            .')'
                        .')'
                        .'|testimonials/(?'
                            .'|(\\d+)(*:1106)'
                            .'|api/(?'
                                .'|approve/([^/]++)(*:1138)'
                                .'|reject/([^/]++)(*:1162)'
                                .'|unpublish/([^/]++)(*:1189)'
                            .')'
                        .')'
                        .'|work\\-schedules/(?'
                            .'|(\\d+)(*:1224)'
                            .'|([^/]++)/(?'
                                .'|change\\-status(*:1259)'
                                .'|delete(*:1274)'
                            .')'
                        .')'
                    .')'
                    .'|pi/(?'
                        .'|blog/validate/([^/]++)/(?'
                            .'|approve(*:1325)'
                            .'|reject(*:1340)'
                        .')'
                        .'|caregiver(?'
                            .'|/(?'
                                .'|proposal/([^/]++)/(?'
                                    .'|accept(*:1393)'
                                    .'|reject(*:1408)'
                                .')'
                                .'|requests/([^/]++)(*:1435)'
                            .')'
                            .'|s/([^/]++)(*:1455)'
                        .')'
                        .'|reviews/caregiver/([^/]++)(*:1491)'
                        .'|messages/conversation/([^/]++)(*:1530)'
                        .'|work\\-schedule/([^/]++)/(?'
                            .'|respond(*:1573)'
                            .'|accept\\-modifications(*:1603)'
                            .'|end(*:1615)'
                        .')'
                    .')'
                .')'
                .'|/c(?'
                    .'|onversacion/iniciar/([^/]++)(*:1660)'
                    .'|uidador/horarios/([^/]++)(*:1694)'
                .')'
                .'|/restablecer\\-contrasena/([^/]++)(*:1737)'
                .'|/payment/success/([^/]++)(*:1771)'
                .'|/uploads/(?'
                    .'|certifications/([^/]++)/([^/]++)(*:1824)'
                    .'|verification/([^/]++)/([^/]++)(*:1863)'
                .')'
                .'|/family/horarios/(?'
                    .'|cuidador(?:/([^/]++))?(*:1915)'
                    .'|modificar(?:/([^/]++))?(*:1947)'
                .')'
                .'|/horarios/([^/]++)/confirmed(*:1985)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        32 => [[['_route' => 'app_blog_preview', '_controller' => 'App\\Controller\\BlogController::preview'], ['token'], null, null, false, true, null]],
        59 => [[['_route' => 'app_blog_show', '_controller' => 'App\\Controller\\BlogController::show'], ['categorySlug', 'slug'], null, null, false, true, null]],
        66 => [[['_route' => 'app_blog_category', '_controller' => 'App\\Controller\\BlogController::category'], ['categorySlug'], null, null, false, true, null]],
        106 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        126 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        168 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        205 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        219 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        239 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        252 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        262 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        301 => [[['_route' => 'admin_admin_show', '_controller' => 'App\\Controller\\Admin\\AdminController::show'], ['id'], null, null, false, true, null]],
        325 => [[['_route' => 'admin_admin_edit', '_controller' => 'App\\Controller\\Admin\\AdminController::edit'], ['id'], null, null, false, false, null]],
        347 => [[['_route' => 'admin_admin_toggle_active', '_controller' => 'App\\Controller\\Admin\\AdminController::toggleActive'], ['id'], ['POST' => 0], null, false, false, null]],
        361 => [[['_route' => 'admin_admin_delete', '_controller' => 'App\\Controller\\Admin\\AdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        384 => [[['_route' => 'admin_blog_show', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::show'], ['id'], null, null, false, true, null]],
        402 => [[['_route' => 'admin_blog_edit', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::edit'], ['id'], null, null, false, false, null]],
        422 => [[['_route' => 'admin_blog_delete', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        443 => [[['_route' => 'admin_blog_publish', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::publish'], ['id'], ['POST' => 0], null, false, false, null]],
        466 => [[['_route' => 'admin_blog_unpublish', '_controller' => 'App\\Controller\\Admin\\BlogAdminController::unpublish'], ['id'], ['POST' => 0], null, false, false, null]],
        497 => [[['_route' => 'admin_caregiver_show', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::show'], ['id'], null, null, false, true, null]],
        536 => [[['_route' => 'admin_caregiver_toggle_verified', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::toggleVerified'], ['id'], ['POST' => 0], null, false, false, null]],
        559 => [[['_route' => 'admin_caregiver_toggle_email_verified', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::toggleEmailVerified'], ['id'], ['POST' => 0], null, false, false, null]],
        574 => [[['_route' => 'admin_caregiver_delete', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        601 => [[['_route' => 'admin_caregiver_clean_availability', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::cleanAvailability'], ['id'], ['POST' => 0], null, false, false, null]],
        627 => [[['_route' => 'admin_caregiver_view_identity_document', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::viewIdentityDocument'], ['id'], ['GET' => 0], null, false, false, null]],
        644 => [[['_route' => 'admin_caregiver_login_as', '_controller' => 'App\\Controller\\Admin\\CaregiverAdminController::loginAs'], ['id'], ['GET' => 0], null, false, false, null]],
        668 => [[['_route' => 'admin_config_show', '_controller' => 'App\\Controller\\Admin\\SiteConfigAdminController::show'], ['id'], null, null, false, true, null]],
        692 => [[['_route' => 'admin_config_edit', '_controller' => 'App\\Controller\\Admin\\SiteConfigAdminController::edit'], ['id'], null, null, false, false, null]],
        706 => [[['_route' => 'admin_config_delete', '_controller' => 'App\\Controller\\Admin\\SiteConfigAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        734 => [[['_route' => 'admin_family_show', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::show'], ['id'], null, null, false, true, null]],
        773 => [[['_route' => 'admin_family_toggle_verified', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::toggleVerified'], ['id'], ['POST' => 0], null, false, false, null]],
        796 => [[['_route' => 'admin_family_toggle_email_verified', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::toggleEmailVerified'], ['id'], ['POST' => 0], null, false, false, null]],
        811 => [[['_route' => 'admin_family_delete', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        837 => [[['_route' => 'admin_family_view_identity_document', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::viewIdentityDocument'], ['id'], ['GET' => 0], null, false, false, null]],
        854 => [[['_route' => 'admin_family_login_as', '_controller' => 'App\\Controller\\Admin\\FamilyAdminController::loginAs'], ['id'], ['GET' => 0], null, false, false, null]],
        893 => [[['_route' => 'admin_insurance_verify', '_controller' => 'App\\Controller\\Admin\\InsuranceAdminController::verifyInsurance'], ['id'], ['POST' => 0], null, false, false, null]],
        917 => [[['_route' => 'admin_insurance_view_certificate', '_controller' => 'App\\Controller\\Admin\\InsuranceAdminController::viewCertificate'], ['id'], ['GET' => 0], null, false, false, null]],
        932 => [[['_route' => 'admin_insurance_reject', '_controller' => 'App\\Controller\\Admin\\InsuranceAdminController::rejectInsurance'], ['id'], ['POST' => 0], null, false, false, null]],
        944 => [[['_route' => 'admin_insurance_serve_file', '_controller' => 'App\\Controller\\Admin\\InsuranceAdminController::serveFile'], ['id'], ['GET' => 0], null, false, false, null]],
        970 => [[['_route' => 'admin_message_show', '_controller' => 'App\\Controller\\Admin\\MessageAdminController::show'], ['id'], null, null, false, true, null]],
        993 => [[['_route' => 'admin_message_delete', '_controller' => 'App\\Controller\\Admin\\MessageAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        1022 => [[['_route' => 'admin_payment_show', '_controller' => 'App\\Controller\\Admin\\PaymentAdminController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1052 => [[['_route' => 'admin_payment_mark_transferred', '_controller' => 'App\\Controller\\Admin\\PaymentAdminController::markAsTransferred'], ['id'], ['POST' => 0], null, false, false, null]],
        1074 => [[['_route' => 'admin_payment_banking_info', '_controller' => 'App\\Controller\\Admin\\PaymentAdminController::getBankingInfo'], ['id'], ['GET' => 0], null, false, false, null]],
        1106 => [[['_route' => 'admin_testimonials_detail', '_controller' => 'App\\Controller\\Admin\\TestimonialAdminController::detail'], ['id'], null, null, false, true, null]],
        1138 => [[['_route' => 'admin_testimonials_approve', '_controller' => 'App\\Controller\\Admin\\TestimonialAdminController::approve'], ['id'], ['POST' => 0], null, false, true, null]],
        1162 => [[['_route' => 'admin_testimonials_reject', '_controller' => 'App\\Controller\\Admin\\TestimonialAdminController::reject'], ['id'], ['POST' => 0], null, false, true, null]],
        1189 => [[['_route' => 'admin_testimonials_unpublish', '_controller' => 'App\\Controller\\Admin\\TestimonialAdminController::unpublish'], ['id'], ['POST' => 0], null, false, true, null]],
        1224 => [[['_route' => 'admin_work_schedule_show', '_controller' => 'App\\Controller\\Admin\\WorkScheduleAdminController::show'], ['id'], null, null, false, true, null]],
        1259 => [[['_route' => 'admin_work_schedule_change_status', '_controller' => 'App\\Controller\\Admin\\WorkScheduleAdminController::changeStatus'], ['id'], ['POST' => 0], null, false, false, null]],
        1274 => [[['_route' => 'admin_work_schedule_delete', '_controller' => 'App\\Controller\\Admin\\WorkScheduleAdminController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        1325 => [[['_route' => 'api_blog_approve', '_controller' => 'App\\Controller\\BlogApiController::approve'], ['token'], ['POST' => 0, 'GET' => 1], null, false, false, null]],
        1340 => [[['_route' => 'api_blog_reject', '_controller' => 'App\\Controller\\BlogApiController::reject'], ['token'], ['POST' => 0, 'GET' => 1], null, false, false, null]],
        1393 => [[['_route' => 'api_caregiver_accept_proposal', '_controller' => 'App\\Controller\\CaregiverDashboardController::acceptProposal'], ['id'], ['POST' => 0], null, false, false, null]],
        1408 => [[['_route' => 'api_caregiver_reject_proposal', '_controller' => 'App\\Controller\\CaregiverDashboardController::rejectProposal'], ['id'], ['POST' => 0], null, false, false, null]],
        1435 => [[['_route' => 'api_caregiver_request_details', '_controller' => 'App\\Controller\\CaregiverDashboardController::getRequestDetails'], ['id'], ['GET' => 0], null, false, true, null]],
        1455 => [[['_route' => 'api_caregiver_detail', '_controller' => 'App\\Controller\\FamilyDashboardController::getCaregiverDetails'], ['id'], ['GET' => 0], null, false, true, null]],
        1491 => [[['_route' => 'api_caregiver_reviews', '_controller' => 'App\\Controller\\FamilyDashboardController::getCaregiverReviews'], ['id'], ['GET' => 0], null, false, true, null]],
        1530 => [[['_route' => 'api_get_conversation', '_controller' => 'App\\Controller\\MessageController::getConversation'], ['userId'], ['GET' => 0], null, false, true, null]],
        1573 => [[['_route' => 'api_work_schedule_respond', '_controller' => 'App\\Controller\\WorkScheduleController::respondToSchedule'], ['id'], ['POST' => 0], null, false, false, null]],
        1603 => [[['_route' => 'api_work_schedule_accept_modifications', '_controller' => 'App\\Controller\\WorkScheduleController::acceptModifications'], ['id'], ['POST' => 0], null, false, false, null]],
        1615 => [[['_route' => 'api_work_schedule_end', '_controller' => 'App\\Controller\\WorkScheduleController::endMission'], ['id'], ['POST' => 0], null, false, false, null]],
        1660 => [[['_route' => 'app_conversation_start', '_controller' => 'App\\Controller\\MessageController::startConversation'], ['workScheduleId'], null, null, false, true, null]],
        1694 => [[['_route' => 'app_caregiver_schedule_review', '_controller' => 'App\\Controller\\WorkScheduleController::caregiverReview'], ['workScheduleId'], null, null, false, true, null]],
        1737 => [[['_route' => 'app_reset_password', '_controller' => 'App\\Controller\\PasswordResetController::reset'], ['token'], null, null, false, true, null]],
        1771 => [[['_route' => 'payment_success', '_controller' => 'App\\Controller\\PaymentSuccessController::paymentSuccess'], ['workScheduleId'], null, null, false, true, null]],
        1824 => [[['_route' => 'serve_certification', '_controller' => 'App\\Controller\\UploadsController::serveCertification'], ['userId', 'filename'], ['GET' => 0], null, false, true, null]],
        1863 => [[['_route' => 'serve_verification', '_controller' => 'App\\Controller\\UploadsController::serveVerification'], ['userId', 'filename'], ['GET' => 0], null, false, true, null]],
        1915 => [[['_route' => 'app_family_schedule_propose', 'caregiverId' => null, '_controller' => 'App\\Controller\\WorkScheduleController::familyPropose'], ['caregiverId'], null, null, false, true, null]],
        1947 => [[['_route' => 'app_family_schedule_modify', 'workScheduleId' => null, '_controller' => 'App\\Controller\\WorkScheduleController::familyPropose'], ['workScheduleId'], null, null, false, true, null]],
        1985 => [
            [['_route' => 'app_schedule_confirmed', '_controller' => 'App\\Controller\\WorkScheduleController::confirmedSchedule'], ['workScheduleId'], null, null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
