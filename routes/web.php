<?php

use Illuminate\Support\Facades\Route;
Auth::routes();

Route::get('/index/clear-cache', function () {
    echo $exitCode = Artisan::call('cache:clear');
    // return what you want
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['prefix' => 'administrator'], function () {
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'dashboard'])->name('admin-dashboard');
        Route::get('/leads', [App\Http\Controllers\Administrator\LeadController::class, 'index'])->name('admin-leads');
    });
    Route::group(['middleware' => ['auth', 'role:super-admin|admin']], function () {
        Route::post('/import', [App\Http\Controllers\Administrator\StudentController::class, 'import'])->name('admin-import-student');
        Route::post('/upload', [App\Http\Controllers\Administrator\MediaController::class, 'save'])->name('admin-save-media');
        Route::post('/upload-review-gallery', [App\Http\Controllers\Administrator\ReviewController::class, 'uploadGallery'])->name('admin-upload-review-gallery');
        Route::group(['middleware' => ['block_file_uploads']], function () {
            //Student
            Route::get('/admin-students', [App\Http\Controllers\Administrator\StudentController::class, 'students'])->name('admin-students');
            Route::get('/student/{id}', [App\Http\Controllers\Administrator\StudentController::class, 'show'])->name('admin-student');
            Route::get('/add-student', [App\Http\Controllers\Administrator\StudentController::class, 'add'])->name('admin-add-student');
            Route::post('/save-student', [App\Http\Controllers\Administrator\StudentController::class, 'save'])->name('admin-save-student');
            Route::post('/insert-student', [App\Http\Controllers\Administrator\StudentController::class, 'insert'])->name('admin-insert-student');
            Route::get('/upload-students', [App\Http\Controllers\Administrator\StudentController::class, 'bulkUpload'])->name('admin-upload-students');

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

            //Institutes
            Route::get('/institutes', [App\Http\Controllers\Administrator\InstituteController::class, 'index'])->name('admin-institutes');
            Route::get('/trash-institutes', [App\Http\Controllers\Administrator\InstituteController::class, 'trash'])->name('admin-trash-institutes');
            Route::get('/add-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'Add'])->name('admin-add-institute');
            Route::get('/view-institute/{uuid}', [App\Http\Controllers\Administrator\InstituteController::class, 'show'])->name('admin-show-institute');
            Route::post('/create-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'create'])->name('admin-create-institute');
            Route::put('/update-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'update'])->name('admin-update-institute');
            Route::post('/get-city-by-state-id', [App\Http\Controllers\Administrator\InstituteController::class, 'getCitiesByStateId'])->name('get-city-by-state-id');
            Route::post('/center/get-center-by-pincode', [App\Http\Controllers\Administrator\InstituteController::class, 'getCenterByPincode'])->name('get-center-by-pincode');
            Route::delete('/delete-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'delete'])->name('admin-delete-institute');
            Route::put('/restore-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'restore'])->name('admin-restore-institute');
            Route::put('/restore-all-institute', [App\Http\Controllers\Administrator\InstituteController::class, 'restoreAll'])->name('admin-restore-all-institute');
            Route::get('/generate-pink-form/{id}', [App\Http\Controllers\Administrator\InstituteController::class, 'generatePinkForm'])->name('admin-generate-pink-form');

            //Courses
            Route::get('/courses', [App\Http\Controllers\Administrator\CourseController::class, 'index'])->name('admin-courses');
            Route::get('/trash-courses', [App\Http\Controllers\Administrator\CourseController::class, 'trash'])->name('admin-trash-courses');
            Route::post('/create-course', [App\Http\Controllers\Administrator\CourseController::class, 'create'])->name('admin-create-course');
            Route::get('/add-course', [App\Http\Controllers\Administrator\CourseController::class, 'add'])->name('admin-add-course');
            Route::get('/view-course/{uuid}', [App\Http\Controllers\Administrator\CourseController::class, 'show'])->name('admin-show-course');
            Route::put('/update-course', [App\Http\Controllers\Administrator\CourseController::class, 'update'])->name('admin-update-course');
            Route::delete('/delete-course', [App\Http\Controllers\Administrator\CourseController::class, 'delete'])->name('admin-delete-course');
            Route::put('/restore-course', [App\Http\Controllers\Administrator\CourseController::class, 'restore'])->name('admin-restore-course');
            Route::put('/restore-all-course', [App\Http\Controllers\Administrator\CourseController::class, 'restoreAll'])->name('admin-restore-all-course');

            //Subjects
            Route::get('/subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'index'])->name('admin-subjects');
            Route::get('/trash-subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'trash'])->name('admin-trash-subjects');
            Route::get('/add-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'Add'])->name('admin-add-subject');
            Route::get('/view-subject/{uuid}', [App\Http\Controllers\Administrator\SubjectController::class, 'show'])->name('admin-show-subject');
            Route::post('/create-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'create'])->name('admin-create-subject');
            Route::put('/update-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'update'])->name('admin-update-subject');
            Route::put('/restore-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restore'])->name('admin-restore-subject');
            Route::put('/restore-all-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restoreAll'])->name('admin-restore-all-subject');

            //Topics
            Route::get('/topics', [App\Http\Controllers\Administrator\TopicController::class, 'index'])->name('admin-topics');
            Route::get('/trash-topics', [App\Http\Controllers\Administrator\TopicController::class, 'trash'])->name('admin-trash-topics');
            Route::get('/add-topic', [App\Http\Controllers\Administrator\TopicController::class, 'Add'])->name('admin-add-topic');
            Route::get('/view-topic/{uuid}', [App\Http\Controllers\Administrator\TopicController::class, 'show'])->name('admin-show-topic');
            Route::post('/create-topic', [App\Http\Controllers\Administrator\TopicController::class, 'create'])->name('admin-create-topic');
            Route::put('/update-topic', [App\Http\Controllers\Administrator\TopicController::class, 'update'])->name('admin-update-topic');
            Route::put('/restore-topic', [App\Http\Controllers\Administrator\TopicController::class, 'restore'])->name('admin-restore-topic');
            Route::put('/restore-all-topic', [App\Http\Controllers\Administrator\TopicController::class, 'restoreAll'])->name('admin-restore-all-topic');

            //Page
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
            Route::get('/view-recruiter/{id}', [App\Http\Controllers\Administrator\RecruiterController::class, 'show'])->name('admin-show-recruiter');
            Route::post('/save-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'save'])->name('admin-save-recruiter');

            //Testimonials
            Route::get('/testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'index'])->name('admin-testimonials');
            Route::get('/trash-testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'trash'])->name('admin-trash-testimonials');
            Route::get('/add-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'add'])->name('admin-add-testimonial');
            Route::get('/view-testimonial/{uuid}', [App\Http\Controllers\Administrator\TestimonialController::class, 'show'])->name('admin-show-testimonial');
            Route::post('/save-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'save'])->name('admin-save-testimonial');
            Route::put('/update-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'update'])->name('admin-update-testimonial');
            Route::put('/restore-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restore'])->name('admin-restore-testimonial');
            Route::put('/restore-all-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restoreAll'])->name('admin-restore-all-testimonial');

            // Reviews
            // Route::get('/reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'index'])->name('admin-reviews');
            // Route::get('/trash-reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'trash'])->name('admin-trash-reviews');
            // Route::get('/add-review', [App\Http\Controllers\Administrator\ReviewController::class, 'add'])->name('admin-add-review');
            // Route::get('/view-review/{uuid}', [App\Http\Controllers\Administrator\ReviewController::class, 'show'])->name('admin-view-review');
            // Route::post('/create-review', [App\Http\Controllers\Administrator\ReviewController::class, 'create'])->name('admin-create-review');
            // Route::put('/update-review', [App\Http\Controllers\Administrator\ReviewController::class, 'update'])->name('admin-update-review');
            // Route::delete('/delete-review', [App\Http\Controllers\Administrator\ReviewController::class, 'delete'])->name('admin-delete-review');
            // Route::put('/restore-review', [App\Http\Controllers\Administrator\ReviewController::class, 'restore'])->name('admin-restore-review');
            // Route::put('/restore-all-review', [App\Http\Controllers\Administrator\ReviewController::class, 'restoreAll'])->name('admin-restore-all-review');

            //Blogs
            Route::get('/blogs', [App\Http\Controllers\Administrator\BlogController::class, 'index'])->name('admin-blogs');
            Route::get('/sync-blogs', [App\Http\Controllers\Administrator\BlogController::class, 'sync'])->name('admin-sync-blogs');
            Route::get('/sync-blog-categories', [App\Http\Controllers\Administrator\BlogController::class, 'syncCategories'])->name('admin-sync-blog-categories');

            Route::get('/trash-blogs', [App\Http\Controllers\Administrator\BlogController::class, 'trash'])->name('admin-trash-blogs');
            Route::get('/add-blog', [App\Http\Controllers\Administrator\BlogController::class, 'add'])->name('admin-add-blog');
            Route::get('/view-blog/{uuid}', [App\Http\Controllers\Administrator\BlogController::class, 'show'])->name('admin-view-blog');
            Route::post('/create-blog', [App\Http\Controllers\Administrator\BlogController::class, 'create'])->name('admin-create-blog');
            Route::put('/update-blog', [App\Http\Controllers\Administrator\BlogController::class, 'update'])->name('admin-update-blog');
            Route::delete('/delete-blog', [App\Http\Controllers\Administrator\BlogController::class, 'delete'])->name('admin-delete-blog');
            Route::put('/restore-blog', [App\Http\Controllers\Administrator\BlogController::class, 'restore'])->name('admin-restore-blog');
            Route::put('/restore-all-blog', [App\Http\Controllers\Administrator\BlogController::class, 'restoreAll'])->name('admin-restore-all-blog');

            //Faqs
            Route::get('/faqs', [App\Http\Controllers\Administrator\FaqController::class, 'index'])->name('admin-faqs');
            Route::get('/trash-faqs', [App\Http\Controllers\Administrator\FaqController::class, 'trash'])->name('admin-trash-faqs');
            Route::get('/add-faq', [App\Http\Controllers\Administrator\FaqController::class, 'add'])->name('admin-add-faq');
            Route::get('/view-faq/{uuid}', [App\Http\Controllers\Administrator\FaqController::class, 'show'])->name('admin-show-faq');
            Route::post('/create-faq', [App\Http\Controllers\Administrator\FaqController::class, 'create'])->name('admin-create-faq');
            Route::put('/update-faq', [App\Http\Controllers\Administrator\FaqController::class, 'update'])->name('admin-update-faq');
            Route::delete('/delete-faq', [App\Http\Controllers\Administrator\FaqController::class, 'delete'])->name('admin-delete-faq');
            Route::put('/restore-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restore'])->name('admin-restore-faq');
            Route::put('/restore-all-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restoreAll'])->name('admin-restore-all-faq');

            //Faq Categories
            Route::get('/faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'index'])->name('admin-faq-categories');
            Route::get('/trash-faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'trash'])->name('admin-trash-faq-categories');
            Route::get('/add-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'add'])->name('admin-add-faq-category');
            Route::get('/view-faq-category/{uuid}', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'show'])->name('admin-show-faq-category');
            Route::post('/create-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'create'])->name('admin-create-faq-category');
            Route::put('/update-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'update'])->name('admin-update-faq-category');
            Route::put('/restore-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restore'])->name('admin-restore-faq-category');
            Route::put('/restore-all-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restoreAll'])->name('admin-restore-all-faq-category');
            Route::delete('/delete-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'delete'])->name('admin-delete-faq-category');

            //Locations
            Route::get('/locations', [App\Http\Controllers\Administrator\LocationController::class, 'index'])->name('admin-locations');
            Route::get('/trash-locations', [App\Http\Controllers\Administrator\LocationController::class, 'trash'])->name('admin-trash-locations');
            Route::get('/add-location', [App\Http\Controllers\Administrator\LocationController::class, 'add'])->name('admin-add-location');
            Route::get('/view-location/{uuid}', [App\Http\Controllers\Administrator\LocationController::class, 'show'])->name('admin-view-location');
            Route::post('/create-location', [App\Http\Controllers\Administrator\LocationController::class, 'create'])->name('admin-create-location');
            Route::put('/update-location', [App\Http\Controllers\Administrator\LocationController::class, 'update'])->name('admin-update-location');
            Route::delete('/delete-location', [App\Http\Controllers\Administrator\LocationController::class, 'delete'])->name('admin-delete-location');
            Route::put('/restore-location', [App\Http\Controllers\Administrator\LocationController::class, 'restore'])->name('admin-restore-location');
            Route::put('/restore-all-location', [App\Http\Controllers\Administrator\LocationController::class, 'restoreAll'])->name('admin-restore-all-location');
            Route::get('/settings', [App\Http\Controllers\Administrator\SettingController::class, 'show'])->name('admin-settings');
            Route::post('/save-settings', [App\Http\Controllers\Administrator\SettingController::class, 'save'])->name('admin-save-settings');

            // Custom Fields (Groups)
            Route::get('/custom-fields', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'index'])->name('admin-custom-fields');
            Route::get('/add-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'add'])->name('admin-add-custom-field');
            Route::post('/create-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'create'])->name('admin-create-custom-field');
            Route::get('/view-custom-field/{uuid}', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'show'])->name('admin-show-custom-field');
            Route::put('/update-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'update'])->name('admin-update-custom-field');
            Route::delete('/delete-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'delete'])->name('admin-delete-custom-field');
            Route::get('/custom-fields/model-records', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'getModelRecords'])->name('admin-custom-field-model-records');

            // File Manager Module
            Route::get('/file-manager', [App\Http\Controllers\Administrator\FileManagerController::class, 'index'])->name('admin-file-manager');
            Route::get('/file-manager/edit', [App\Http\Controllers\Administrator\FileManagerController::class, 'editFile'])->name('admin-file-manager-edit');
            Route::post('/file-manager/save', [App\Http\Controllers\Administrator\FileManagerController::class, 'saveFile'])->name('admin-file-manager-save');
            Route::post('/file-manager/create-file', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFile'])->name('admin-file-manager-create-file');
            Route::post('/file-manager/create-folder', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFolder'])->name('admin-file-manager-create-folder');
            Route::post('/file-manager/upload', [App\Http\Controllers\Administrator\FileManagerController::class, 'uploadFile'])->name('admin-file-manager-upload');
        
            // Google Reviews & GMB Posts
            Route::get('/reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'index'])->name('admin-reviews');
            Route::get('/reviews/auth', [App\Http\Controllers\Administrator\ReviewController::class, 'auth'])->name('admin-google-auth');
            Route::get('/reviews/callback', [App\Http\Controllers\Administrator\ReviewController::class, 'callback'])->name('admin-google-callback');
            Route::get('/sync-reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'syncReviews'])->name('admin-sync-reviews');
            Route::get('/reviews/sync-sheet', [App\Http\Controllers\Administrator\ReviewController::class, 'syncFromSheet'])->name('admin-sync-reviews-sheet');
            Route::get('/reviews/sync-location/{locationId}', [App\Http\Controllers\Administrator\ReviewController::class, 'syncLocation'])->name('admin-sync-location-reviews');
            Route::get('/sync-posts', [App\Http\Controllers\Administrator\GmbPostController::class, 'syncPosts'])->name('admin-sync-posts');
            Route::get('/reviews/sync-posts/{locationId?}', [App\Http\Controllers\Administrator\GmbPostController::class, 'syncPosts'])->name('admin-sync-posts-location');


            // Google My Business (GMB) Posts Management
            Route::get('/admin-gmb-posts', [App\Http\Controllers\Administrator\GmbPostController::class, 'index'])->name('admin-gmb-posts');
            Route::post('/admin-gmb-posts/bulk-draft', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft'])->name('admin-gmb-posts-bulk-draft');
            Route::post('/admin-bulk-post', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft'])->name('admin-bulk-post');
            Route::post('/admin-gmb-posts/bulk-publish', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkPublish'])->name('admin-gmb-posts-bulk-publish');
            Route::post('/admin-gmb-posts/bulk-action', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkAction'])->name('admin-gmb-posts-bulk-action');
            Route::match(['get', 'post', 'put'], '/admin-gmb-posts/update/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'update'])->name('admin-update-post');
            Route::match(['get', 'post'], '/admin-gmb-posts/toggle-status/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'togglePostStatus'])->name('admin-toggle-post-status');
            Route::match(['get', 'post'], '/admin-gmb-posts/publish-to-google/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'publishSingleToGoogle'])->name('admin-publish-post-to-google');
            Route::match(['get', 'post', 'delete'], '/admin-gmb-posts/delete/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'deletePost'])->name('admin-delete-post');

            // Post Schedulers CRUD
            Route::get('/post-schedulers', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'index'])->name('admin-post-schedulers');
            Route::get('/trash-post-schedulers', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'trash'])->name('admin-trash-post-schedulers');
            Route::get('/add-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'add'])->name('admin-add-post-scheduler');
            Route::get('/view-post-scheduler/{uuid}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'show'])->name('admin-view-post-scheduler');
            Route::post('/create-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'create'])->name('admin-create-post-scheduler');
            Route::put('/update-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'update'])->name('admin-update-post-scheduler');
            Route::delete('/delete-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'delete'])->name('admin-delete-post-scheduler');
            Route::put('/restore-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'restore'])->name('admin-restore-post-scheduler');
            Route::delete('/destroy-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'destroy'])->name('admin-destroy-post-scheduler');
        });

        // Media Module
        Route::get('/media', [App\Http\Controllers\Administrator\MediaController::class, 'index'])->name('admin-media');
        Route::get('/view-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'view'])->name('admin-view-file');
        Route::post('/save-file', [App\Http\Controllers\Administrator\MediaController::class, 'updateFile'])->name('admin-save-file');
        Route::post('/search-media', [App\Http\Controllers\Administrator\MediaController::class, 'search'])->name('admin-search-media');

        Route::get('/generate-certificate/{id}', [App\Http\Controllers\Administrator\CertificateController::class, 'generate'])->name('admin-generate-certificate');
        Route::get('/certificate/{id}', [App\Http\Controllers\Administrator\CertificateController::class, 'print'])->name('admin-certificate');
    });
});
Route::any('/sync-gmb-posts', [App\Http\Controllers\Administrator\GmbPostController::class, 'syncPosts'])->name('sync-gmb-posts');
Route::get('/google-reviews/callback', [App\Http\Controllers\Administrator\ReviewController::class, 'callback'])->name('google-reviews-public-callback');
Route::group(['middleware' => ['block_file_uploads']], function () {
    Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('website');
    Route::get('/{slug}', [App\Http\Controllers\PageController::class, 'index'])->name('page-view')->where('slug', '([A-Za-z0-9\-]+)');
    Route::get('/ads/{slug}', [App\Http\Controllers\AdPageController::class, 'index'])->name('ad-page-view')->where('slug', '([A-Za-z0-9\-]+)');
    Route::get('/courses/{slug}', [App\Http\Controllers\CourseController::class, 'view'])->name('view-courses');
    Route::get('/institutes/{slug}', [App\Http\Controllers\InstituteController::class, 'view'])->name('view-institute');
    Route::get('/location/{slug}', [App\Http\Controllers\LocationController::class, 'index'])->name('location');

    //Enquiry Form
    Route::get('/student/enquiry-form/{code}', [App\Http\Controllers\EnquiryController::class, 'show'])->name('student-enquiry-form');
    Route::post('/student/enquiry-form', [App\Http\Controllers\EnquiryController::class, 'store'])->name('store-enquiry-form');
    Route::post('/student/get-city-by-state', [App\Http\Controllers\EnquiryController::class, 'getCitiesByState'])->name('get-cities-by-state');
    

    Route::post('/submit-mobile-otp', [App\Http\Controllers\IndexController::class, 'submitMobileOtp'])->name('submit-mobile-otp');
    Route::post('/insert-lead-records', [App\Http\Controllers\IndexController::class, 'insertLeadRecord'])->name('insert-lead-records');
    Route::post('/capture-lead', [App\Http\Controllers\IndexController::class, 'captureLead'])->name('capture-lead');
    Route::post('/save-contact', [App\Http\Controllers\IndexController::class, 'saveContact'])->name('save-contact');

    //Backup
    Route::get('/google/auth', [App\Http\Controllers\GoogleDriveController::class, 'auth'])->name('google-auth');
    Route::get('/google/callback', [App\Http\Controllers\GoogleDriveController::class, 'callback'])->name('google-callback');
    Route::get('/google/upload', [App\Http\Controllers\GoogleDriveController::class, 'upload'])->name('google-upload');

    Route::get('/certificate/{code}', [App\Http\Controllers\CertificateController::class, 'show'])->name('certificate');
    Route::post('/index/google-reviews', [App\Http\Controllers\IndexController::class, 'reviews'])->name('index-reviews');
    Route::fallback(function () {
        abort(404);
    });
});