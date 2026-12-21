<?php

use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE, PATCH');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, Origin, Authorization');
Auth::routes();

Route::get('/index/clear-cache', function () {
    echo $exitCode = Artisan::call('cache:clear');
});

Route::group(['prefix' => 'administrator', 'namespace' => 'Admin'], function () {
    Route::get('/signin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/signin', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
    Route::post('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');

    Route::group(['middleware' => ['auth', 'role:super-admin|admin']], function () {
        Route::group(['middleware' => ['block_file_uploads']], function () {
            Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'index'])->name('administrator');
            Route::get('/dashboard', [App\Http\Controllers\Administrator\IndexController::class, 'index'])->name('dashboard');
            Route::get('/profile', [App\Http\Controllers\Administrator\IndexController::class, 'profile'])->name('administrator-profile');
            Route::post('/update-profile', [App\Http\Controllers\Administrator\IndexController::class, 'saveProfile'])->name('administrator-update-profile');
            Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('administrator-logout');
            Route::get('/update-password/{id}', [App\Http\Controllers\Administrator\IndexController::class, 'updatePassword'])->name('administrator-update-password');

            //Users
            Route::get('/user/{mail}', [App\Http\Controllers\Administrator\UserController::class, 'view'])->name('admin-view-user');
            Route::get('/file-upload', [App\Http\Controllers\Administrator\IndexController::class, 'fileUpload'])->name('file-upload');
            Route::post('/file-upload', [App\Http\Controllers\Administrator\IndexController::class, 'saveFileUpload'])->name('save-file-upload');

            //Leads
            Route::get('/leads', [App\Http\Controllers\Administrator\LeadController::class, 'index'])->name('admin-leads');
            //Page
            Route::get('/pages', [App\Http\Controllers\Administrator\PageController::class, 'index'])->name('admin-pages');
            Route::get('/trash-pages', [App\Http\Controllers\Administrator\PageController::class, 'trash'])->name('admin-trash-pages');
            Route::get('/add-page', [App\Http\Controllers\Administrator\PageController::class, 'Add'])->name('admin-add-page');
            Route::get('/view-page/{uuid}', [App\Http\Controllers\Administrator\PageController::class, 'show'])->name('admin-view-page');
            Route::post('/create-page', [App\Http\Controllers\Administrator\PageController::class, 'create'])->name('admin-create-page');
            Route::put('/update-page', [App\Http\Controllers\Administrator\PageController::class, 'update'])->name('admin-update-page');
            Route::delete('/delete-page', [App\Http\Controllers\Administrator\PageController::class, 'delete'])->name('admin-delete-page');
            Route::put('/restore-page', [App\Http\Controllers\Administrator\PageController::class, 'restore'])->name('admin-restore-page');
            Route::put('/restore-all-page', [App\Http\Controllers\Administrator\PageController::class, 'restoreAll'])->name('admin-restore-all-page');

            //AdPage
            Route::get('/ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'index'])->name('admin-ad-pages');
            Route::get('/trash-ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'trash'])->name('admin-trash-ad-pages');
            Route::get('/add-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'Add'])->name('admin-add-ad-page');
            Route::get('/view-ad-page/{uuid}', [App\Http\Controllers\Administrator\AdPageController::class, 'show'])->name('admin-ad-view-page');
            Route::post('/create-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'create'])->name('admin-create-ad-page');
            Route::put('/update-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'update'])->name('admin-update-ad-page');
            Route::delete('/delete-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'delete'])->name('admin-delete-ad-page');
            Route::put('/restore-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'restore'])->name('admin-restore-ad-page');
            Route::put('/restore-all-page', [App\Http\Controllers\Administrator\PageController::class, 'restoreAll'])->name('admin-restore-all-page');

            //Courses
            Route::get('/courses', [App\Http\Controllers\Administrator\CourseController::class, 'index'])->name('admin-courses');
            Route::get('/trash-courses', [App\Http\Controllers\Administrator\CourseController::class, 'trash'])->name('admin-trash-courses');
            Route::post('/create-course', [App\Http\Controllers\Administrator\CourseController::class, 'create'])->name('admin-create-course');
            Route::get('/add-course', [App\Http\Controllers\Administrator\CourseController::class, 'add'])->name('admin-add-course');
            Route::get('/view-course/{uuid}', [App\Http\Controllers\Administrator\CourseController::class, 'show'])->name('admin-show-course');
            Route::put('/update-course', [App\Http\Controllers\Administrator\CourseController::class, 'update'])->name('admin-update-course');
            Route::put('/restore-course', [App\Http\Controllers\Administrator\CourseController::class, 'restore'])->name('admin-restore-course');
            Route::put('/restore-all-course', [App\Http\Controllers\Administrator\CourseController::class, 'restoreAll'])->name('admin-restore-all-course');

            //Semester
            Route::post('/create-semester', [App\Http\Controllers\Administrator\SemesterController::class, 'create'])->name('admin-create-semester');
            Route::put('/update-semester', [App\Http\Controllers\Administrator\SemesterController::class, 'update'])->name('admin-update-semester');
            Route::delete('/delete-semester', [App\Http\Controllers\Administrator\SemesterController::class, 'delete'])->name('admin-delete-semester');

            //Subjects
            Route::get('/subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'index'])->name('admin-subjects');
            Route::get('/trash-subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'trash'])->name('admin-trash-subjects');
            Route::get('/add-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'Add'])->name('admin-add-subject');
            Route::get('/view-subject/{uuid}', [App\Http\Controllers\Administrator\SubjectController::class, 'show'])->name('admin-show-subject');
            Route::post('/create-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'create'])->name('admin-create-subject');
            Route::put('/update-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'update'])->name('admin-update-subject');
            Route::delete('/delete-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'delete'])->name('admin-delete-subject');
            Route::put('/restore-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restore'])->name('admin-restore-subject');
            Route::put('/restore-all-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restoreAll'])->name('admin-restore-all-subject');

            //Universities
            Route::get('/universities', [App\Http\Controllers\Administrator\UniversityController::class, 'index'])->name('admin-universities');
            Route::get('/trash-universities', [App\Http\Controllers\Administrator\UniversityController::class, 'trash'])->name('admin-trash-universities');
            Route::get('/add-university', [App\Http\Controllers\Administrator\UniversityController::class, 'Add'])->name('admin-add-university');
            Route::get('/view-university/{uuid}', [App\Http\Controllers\Administrator\UniversityController::class, 'show'])->name('admin-show-university');
            Route::post('/create-university', [App\Http\Controllers\Administrator\UniversityController::class, 'create'])->name('admin-create-university');
            Route::put('/update-university', [App\Http\Controllers\Administrator\UniversityController::class, 'update'])->name('admin-update-university');
            Route::delete('/delete-university', [App\Http\Controllers\Administrator\UniversityController::class, 'delete'])->name('admin-delete-university');
            Route::put('/restore-university', [App\Http\Controllers\Administrator\UniversityController::class, 'restore'])->name('admin-restore-university');
            Route::put('/restore-all-university', [App\Http\Controllers\Administrator\UniversityController::class, 'restoreAll'])->name('admin-restore-all-university');
            Route::post('/get-city-by-state-id', [App\Http\Controllers\Administrator\UniversityController::class, 'getCitiesByStateId'])->name('get-city-by-state-id');

            //Tags
            Route::get('/tags', [App\Http\Controllers\Administrator\TagController::class, 'index'])->name('admin-tags');
            Route::post('/get-tags', [App\Http\Controllers\Administrator\TagController::class, 'getTags'])->name('admin-get-tags');
            Route::get('/add-tag', [App\Http\Controllers\Administrator\TagController::class, 'add'])->name('admin-add-tag');
            Route::get('/view-tag/{id}', [App\Http\Controllers\Administrator\TagController::class, 'show'])->name('admin-view-tag');
            Route::post('/save-tag', [App\Http\Controllers\Administrator\TagController::class, 'save'])->name('admin-save-tag');
            Route::get('/delete-tag/{id}', [App\Http\Controllers\Administrator\TagController::class, 'delete'])->name('admin-delete-tag');

            //Review
            Route::get('/reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'index'])->name('admin-reviews');
            Route::get('/view-review/{id}', [App\Http\Controllers\Administrator\ReviewController::class, 'show'])->name('admin-view-review');
            Route::post('/save-review', [App\Http\Controllers\Administrator\ReviewController::class, 'save'])->name('admin-save-review');

            //Contacts
            Route::get('/contacts', [App\Http\Controllers\Administrator\ContactController::class, 'index'])->name('admin-contacts');
            Route::get('/view-contact/{id}', [App\Http\Controllers\Administrator\ContactController::class, 'show'])->name('admin-view-contact');
            Route::get('/settings', [App\Http\Controllers\Administrator\SettingController::class, 'show'])->name('admin-settings');
            Route::get('/general-settings', [App\Http\Controllers\Administrator\SettingController::class, 'general'])->name('admin-general-settings');
            Route::post('/save-settings', [App\Http\Controllers\Administrator\SettingController::class, 'save'])->name('admin-save-settings');
            Route::post('/save-env', [App\Http\Controllers\Administrator\SettingController::class, 'saveEnv'])->name('admin-save-env');

            //Testimonials
            Route::get('/testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'index'])->name('admin-testimonials');
            Route::get('/trash-testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'trash'])->name('admin-trash-testimonials');
            Route::get('/add-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'add'])->name('admin-add-testimonial');
            Route::get('/view-testimonial/{uuid}', [App\Http\Controllers\Administrator\TestimonialController::class, 'show'])->name('admin-show-testimonial');
            Route::post('/create-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'create'])->name('admin-create-testimonial');
            Route::put('/update-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'update'])->name('admin-update-testimonial');
            Route::delete('/delete-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'delete'])->name('admin-delete-testimonial');
            Route::put('/restore-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restore'])->name('admin-restore-testimonial');
            Route::put('/restore-all-testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'restoreAll'])->name('admin-restore-all-testimonials');

            //Placements
            Route::get('/placements', [App\Http\Controllers\Administrator\PlacementController::class, 'index'])->name('admin-placements');
            Route::get('/trash-placements', [App\Http\Controllers\Administrator\PlacementController::class, 'trash'])->name('admin-trash-placements');
            Route::get('/add-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'Add'])->name('admin-add-placement');
            Route::get('/view-placement/{uuid}', [App\Http\Controllers\Administrator\PlacementController::class, 'show'])->name('admin-view-placement');
            Route::post('/create-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'create'])->name('admin-create-placement');
            Route::put('/update-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'update'])->name('admin-update-placement');
            Route::delete('/delete-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'delete'])->name('admin-delete-placement');
            Route::put('/restore-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restore'])->name('admin-restore-placement');
            Route::put('/restore-all-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restoreAll'])->name('admin-restore-all-placement');

            //Recruiters
            Route::get('/recruiters', [App\Http\Controllers\Administrator\RecruiterController::class, 'index'])->name('admin-recruiters');
            Route::get('/add-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'add'])->name('admin-add-recruiter');
            Route::get('/view-recruiter/{id}', [App\Http\Controllers\Administrator\RecruiterController::class, 'show'])->name('admin-view-recruiter');
            Route::post('/save-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'save'])->name('admin-save-recruiter');
            Route::get('/delete-recruiter/{id}', [App\Http\Controllers\Administrator\RecruiterController::class, 'delete'])->name('admin-delete-recruiter');

            //Gallery
            Route::get('/galleries', [App\Http\Controllers\Administrator\GalleryController::class, 'index'])->name('admin-gallery');
            Route::get('/add-gallery', [App\Http\Controllers\Administrator\GalleryController::class, 'add'])->name('admin-add-gallery');
            Route::get('/view-gallery/{id}', [App\Http\Controllers\Administrator\GalleryController::class, 'show'])->name('admin-view-gallery');
            Route::get('/delete-gallery/{id}', [App\Http\Controllers\Administrator\GalleryController::class, 'delete'])->name('admin-delete-gallery');
            Route::post('/save-gallery', [App\Http\Controllers\Administrator\GalleryController::class, 'save'])->name('admin-save-gallery');

            //Faqs
            Route::get('/faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'index'])->name('admin-faq-categories');
            Route::get('/trash-faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'trash'])->name('admin-trash-faq-categories');
            Route::get('/add-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'add'])->name('admin-add-faq-category');
            Route::post('/create-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'create'])->name('admin-create-faq-category');
            Route::get('/view-faq-category/{uuid}', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'show'])->name('admin-show-faq-category');
            Route::put('/update-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'update'])->name('admin-update-faq-category');
            Route::delete('/delete-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'delete'])->name('admin-delete-faq-category');
            Route::put('/restore-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restore'])->name('admin-restore-faq-category');
            Route::put('/restore-all-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restoreAll'])->name('admin-restore-all-faq-category');

            //Counselors
            Route::get('/counselors', [App\Http\Controllers\Administrator\CounselorController::class, 'index'])->name('admin-counselors');
            Route::get('/trash-counselors', [App\Http\Controllers\Administrator\CounselorController::class, 'trash'])->name('admin-trash-counselors');
            Route::get('/add-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'add'])->name('admin-add-counselor');
            Route::get('/view-counselor/{uuid}', [App\Http\Controllers\Administrator\CounselorController::class, 'show'])->name('admin-view-counselor');
            Route::post('/create-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'create'])->name('admin-create-counselor');
            Route::put('/update-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'update'])->name('admin-update-counselor');
            Route::delete('/delete-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'delete'])->name('admin-delete-counselor');
            Route::put('/restore-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'restore'])->name('admin-restore-counselor');
            Route::put('/restore-all-counselor', [App\Http\Controllers\Administrator\CounselorController::class, 'restoreAll'])->name('admin-restore-all-counselor');

            //Faqs
            Route::get('/faqs', [App\Http\Controllers\Administrator\FaqController::class, 'index'])->name('admin-faqs');
            Route::get('/trash-faqs', [App\Http\Controllers\Administrator\FaqController::class, 'trash'])->name('admin-trash-faqs');
            Route::get('/add-faq', [App\Http\Controllers\Administrator\FaqController::class, 'add'])->name('admin-add-faq');
            Route::post('/create-faq', [App\Http\Controllers\Administrator\FaqController::class, 'create'])->name('admin-create-faq');
            Route::get('/view-faq/{uuid}', [App\Http\Controllers\Administrator\FaqController::class, 'show'])->name('admin-show-faq');
            Route::put('/update-faq', [App\Http\Controllers\Administrator\FaqController::class, 'update'])->name('admin-update-faq');
            Route::delete('/delete-faq', [App\Http\Controllers\Administrator\FaqController::class, 'delete'])->name('admin-delete-faq');
            Route::put('/restore-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restore'])->name('admin-restore-faq');
            Route::put('/restore-all-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restoreAll'])->name('admin-restore-all-faq');

            Route::get('/consultants', [App\Http\Controllers\Administrator\ConsultantController::class, 'index'])->name('admin-consultants');
            Route::get('/trash-consultants', [App\Http\Controllers\Administrator\ConsultantController::class, 'trash'])->name('admin-trash-consultants');
            Route::get('/add-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'add'])->name('admin-add-consultant');
            Route::post('/create-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'create'])->name('admin-create-consultant');
            Route::get('/view-consultant/{uuid}', [App\Http\Controllers\Administrator\ConsultantController::class, 'show'])->name('admin-view-consultant');
            Route::put('/update-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'update'])->name('admin-update-consultant');
            Route::delete('/delete-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'delete'])->name('admin-delete-consultant');
            Route::put('/restore-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'restore'])->name('admin-restore-consultant');
            Route::put('/restore-all-consultant', [App\Http\Controllers\Administrator\ConsultantController::class, 'restoreAll'])->name('admin-restore-all-consultant');

            // Custom Fields (Groups)
            Route::get('/custom-fields', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'index'])->name('admin-custom-fields');
            Route::get('/add-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'add'])->name('admin-add-custom-field');
            Route::post('/create-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'create'])->name('admin-create-custom-field');
            Route::get('/view-custom-field/{uuid}', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'show'])->name('admin-show-custom-field');
            Route::put('/update-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'update'])->name('admin-update-custom-field');
            Route::delete('/delete-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'delete'])->name('admin-delete-custom-field');
            Route::get('/custom-fields/model-records', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'getModelRecords'])->name('admin-custom-field-model-records');

            //Roles & Permissions
            Route::get('/roles', [App\Http\Controllers\Administrator\RoleController::class, 'index'])->name('admin-roles');
            Route::post('/create-role', [App\Http\Controllers\Administrator\RoleController::class, 'create'])->name('admin-create-role');
            Route::post('/create-user', [App\Http\Controllers\Administrator\RoleController::class, 'createUser'])->name('admin-create-user');
            Route::post('/assign-user-role', [App\Http\Controllers\Administrator\RoleController::class, 'assignRole'])->name('admin-assign-user-role');
            Route::post('/update-role/{id}', [App\Http\Controllers\Administrator\RoleController::class, 'update'])->name('admin-update-role');

            Route::get('/permissions', [App\Http\Controllers\Administrator\PermissionController::class, 'index'])->name('admin-permissions');
            Route::post('/create-permission', [App\Http\Controllers\Administrator\PermissionController::class, 'create'])->name('admin-create-permission');

            // Dynamic Forms
            Route::get('/dynamic-forms', [App\Http\Controllers\Administrator\DynamicFormController::class, 'index'])->name('admin-dynamic-forms');
            Route::get('/add-dynamic-form', [App\Http\Controllers\Administrator\DynamicFormController::class, 'add'])->name('admin-add-dynamic-form');
            Route::post('/create-dynamic-form', [App\Http\Controllers\Administrator\DynamicFormController::class, 'create'])->name('admin-create-dynamic-form');
            Route::get('/edit-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'edit'])->name('admin-edit-dynamic-form');
            Route::put('/update-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'update'])->name('admin-update-dynamic-form');
            Route::delete('/delete-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'delete'])->name('admin-delete-dynamic-form');

            //Menus
            Route::get('/menus', [App\Http\Controllers\Administrator\MenuController::class, 'index'])->name('admin-menus');
            Route::get('/add-menu', [App\Http\Controllers\Administrator\MenuController::class, 'add'])->name('admin-add-menu');
            Route::post('/create-menu', [App\Http\Controllers\Administrator\MenuController::class, 'create'])->name('admin-create-menu');
            Route::get('/view-menu/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'show'])->name('admin-view-menu');
            Route::put('/update-menu', [App\Http\Controllers\Administrator\MenuController::class, 'update'])->name('admin-update-menu');
            Route::delete('/delete-menu', [App\Http\Controllers\Administrator\MenuController::class, 'delete'])->name('admin-delete-menu');
            Route::get('/menu-builder/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'builder'])->name('admin-menu-builder');

            //Menu Items
            Route::post('/create-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'create'])->name('admin-create-menu-item');
            Route::put('/update-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'update'])->name('admin-update-menu-item');
            Route::delete('/delete-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'delete'])->name('admin-delete-menu-item');
            Route::post('/order-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'order'])->name('admin-order-menu-item');
        });
         // File Manager Module
        Route::get('/file-manager', [App\Http\Controllers\Administrator\FileManagerController::class, 'index'])->name('admin-file-manager');
        Route::get('/file-manager/edit', [App\Http\Controllers\Administrator\FileManagerController::class, 'editFile'])->name('admin-file-manager-edit');
        Route::post('/file-manager/save', [App\Http\Controllers\Administrator\FileManagerController::class, 'saveFile'])->name('admin-file-manager-save');
        Route::post('/file-manager/create-file', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFile'])->name('admin-file-manager-create-file');
        Route::post('/file-manager/create-folder', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFolder'])->name('admin-file-manager-create-folder');
        Route::post('/file-manager/upload', [App\Http\Controllers\Administrator\FileManagerController::class, 'uploadFile'])->name('admin-file-manager-upload');

    });

    // Media 
    Route::group(['middleware' => ['auth', 'role:super-admin|admin']], function () {
        Route::get('/media', [App\Http\Controllers\Administrator\MediaController::class, 'index'])->name('admin-media');
        Route::get('/view-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'view'])->name('admin-view-file');
        Route::post('/upload', [App\Http\Controllers\Administrator\MediaController::class, 'save'])->name('admin-upload-media');
        Route::post('/save-file', [App\Http\Controllers\Administrator\MediaController::class, 'updateFile'])->name('admin-save-file');
        Route::get('/delete-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'delete'])->name('admin-delete-job');
        Route::post('/search-media', [App\Http\Controllers\Administrator\MediaController::class, 'search'])->name('admin-search-media');
    });
});

Route::group(['middleware' => ['block_file_uploads']], function () {
    Route::get('{slug}', [App\Http\Controllers\PageController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('page');
    Route::get('/ads/{slug}', [App\Http\Controllers\AdPageController::class, 'index'])->name('ad-page-view')->where('slug', '([A-Za-z0-9\-]+)');
    Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('website');

    Route::get('/programs/{slug}', [App\Http\Controllers\CourseController::class, 'view'])->name('course');
    Route::get('/universities/{slug}', [App\Http\Controllers\UniversityController::class, 'view'])->name('university');
    Route::get('/category/{slug}', [App\Http\Controllers\SubjectController::class, 'view'])->name('subject');

    Route::post('/submit-mobile-otp', [App\Http\Controllers\IndexController::class, 'submitMobileOtp'])->name('submit-mobile-otp');
    Route::post('/insert-lead-records', [App\Http\Controllers\IndexController::class, 'insertLeadRecord'])->name('insert-lead-records');
    Route::post('/capture-lead', [App\Http\Controllers\IndexController::class, 'captureLead'])->name('capture-lead');
    Route::post('/save-contact', [App\Http\Controllers\IndexController::class, 'saveContact'])->name('save-contact');
    Route::post('/ad-save-lead', [App\Http\Controllers\IndexController::class, 'tempSaveLead'])->name('ad-save-lead');

    Route::get('/consultant/{code}', [App\Http\Controllers\ConsultantController::class, 'view'])->name('consultant')->where('code', '([A-Za-z0-9\-]+)');
    Route::post('/save-consultant-lead', [App\Http\Controllers\ConsultantController::class, 'saveConsultantLead'])->name('save-consultant-lead');
    Route::post('/get-course-by-university', [App\Http\Controllers\ConsultantController::class, 'getCourseByUniversity'])->name('get-course-by-university');
    Route::post('/cities-by-state-id', [App\Http\Controllers\IndexController::class, 'getCitiesByStateId'])->name('cities-by-state-id');

    //Api
    Route::get('/api/primary-menu', [App\Http\Controllers\ApiController::class, 'primaryMenu'])->name('api-primary-menu');
    Route::get('/api/footer-menu', [App\Http\Controllers\ApiController::class, 'footerMenu'])->name('api-footer-menu');
    Route::get('/api/courses', [App\Http\Controllers\ApiController::class, 'courses'])->name('api-courses');
    Route::get('/api/universities', [App\Http\Controllers\ApiController::class, 'universities'])->name('api-universities');
    Route::get('/api/setting/{key}', [App\Http\Controllers\ApiController::class, 'setting'])->name('api-setting');
    Route::post('/api/depricated-vgu-form', [App\Http\Controllers\ApiController::class, 'vguFormSubmit'])->name('api-depricated-vgu-form');
    Route::post('/api/depricated-abtu-form', [App\Http\Controllers\ApiController::class, 'abtuFormSubmit'])->name('api-depricated-abtu-form');
    Route::post('/api/meritto-leads', [App\Http\Controllers\ApiController::class, 'merittoleads'])->name('api-meritto-leads');
     //Backup
    Route::get('/google/auth', [App\Http\Controllers\GoogleDriveController::class, 'auth'])->name('google-auth');
    Route::get('/google/callback', [App\Http\Controllers\GoogleDriveController::class, 'callback'])->name('google-callback');
    Route::get('/google/upload', [App\Http\Controllers\GoogleDriveController::class, 'upload'])->name('google-upload');

});