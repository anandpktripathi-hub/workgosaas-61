<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\EstimationController;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\PaystackPaymentController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\FlutterwavePaymentController;
use App\Http\Controllers\RazorpayPaymentController;
use App\Http\Controllers\PaytmPaymentController;
use App\Http\Controllers\MercadoPaymentController;
use App\Http\Controllers\MolliePaymentController;
use App\Http\Controllers\SkrillPaymentController;
use App\Http\Controllers\CoingatePaymentController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\PaymentWallController;
use App\Http\Controllers\ToyyibpayController;
use App\Http\Controllers\PayfastController;
use App\Http\Controllers\BankTransferController;
use App\Http\Controllers\SSpayController;
use App\Http\Controllers\IyziPayController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\NotificationTemplatesController;
use App\Http\Controllers\LeadstagesController;
use App\Http\Controllers\ProjectstagesController;
use App\Http\Controllers\LeadsourceController;
use App\Http\Controllers\LabelsController;
use App\Http\Controllers\ProductunitsController;
use App\Http\Controllers\ExpensesCategoryController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\CalenderController;
use App\Http\Controllers\BugStatusController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\PlanRequestController;
use App\Http\Controllers\TimeTrackerController;
use App\Http\Controllers\ZoommeetingController;
use App\Http\Controllers\AiTemplateController;
use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\ProjectReportController;
use App\Http\Controllers\KhaltiPaymentController;
use App\Http\Controllers\OzowController;
use App\Http\Controllers\AuthorizeNetController;
use App\Http\Controllers\TapController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');


require __DIR__ . '/auth.php';


// For email verification
// Route::get('/verify-email/{lang?}', [Auth\EmailVerificationPromptController::class, '__invoke',])->name('verification.notice');
Route::get('/verify-email/{id}/{hash}', [Auth\VerifyEmailController::class, '__invoke',])->name('verification.verify')->middleware('auth');
// Route::get('/email/verification-notification', [Auth\EmailVerificationNotificationController::class, 'store',])->name('verification.send');
Route::any('/password-reset', [Auth\NewPasswordController::class, 'store'])->name('new.password.store');

// Route::get('/login/{lang?}', [Auth\AuthenticatedSessionController::class, 'showLoginForm'])->name('login');
Route::get('/register/{ref_id?}/{lang?}', [Auth\RegisteredUserController::class, 'showRegistrationForm'])->name('register');
Route::get('searchJson', [ProjectsController::class, 'getSearchJson'])->name('search.json')->middleware(['auth', 'XSS']);
Route::get('/', [DashboardController::class, 'index'])->name('dashboards')->middleware(['XSS']);

// Copy
Route::get('/invoices/pay/{invoice}', [InvoiceController::class, 'payinvoice'])->name('pay.invoice');
Route::get('/estimations/pay/{estimation}', [EstimationController::class, 'payestimation'])->name('pay.estimation');

// Shared Project Setting
Route::any('projects/link/{id}', [ProjectsController::class, 'projectlink'])->name('copy.project');
Route::get('projects/link/change_lang_copylink/{lang}', [ProjectsController::class, 'changeLangcopylink'])->name('change_lang_copylink')->middleware(['XSS']);

// Print
Route::get('invoices/{id}/get_invoice', [InvoiceController::class, 'printInvoice'])->name('get.invoice');
Route::get('estimations/{id}/get_estimation', [EstimationController::class, 'printEstimation'])->name('get.estimation')->middleware('XSS');
Route::get('contract/{id}/get_contract', [ContractsController::class, 'printContract'])->name('get.contract');

// Download
Route::get('contract/pdf/{id}', [ContractsController::class, 'pdffromcontract'])->name('contract.download.pdf');



//================================= Invoice Payment Gateways  ====================================//

Route::post('/invoice-pay-with-paystack', [PaystackPaymentController::class, 'invoicePayWithPaystack'])->name('invoice.pay.with.paystack')->middleware('XSS');
Route::get('/invoice/paystack/{pay_id}/{invoice_id}', [PaystackPaymentController::class, 'getInvociePaymentStatus'])->name('invoice.paystack');

Route::post('/{id}/pay-with-paypal', [PaypalController::class, 'clientPayWithPaypal'])->name('client.pay.with.paypal')->middleware('XSS');
Route::get('/{id}/get-payment-status/{amount}', [PaypalController::class, 'clientGetPaymentStatus'])->name('client.get.payment.status');


Route::post('/invoice-pay-with-flaterwave', [FlutterwavePaymentController::class, 'invoicePayWithFlutterwave'])->name('invoice.pay.with.flaterwave')->middleware('XSS');
Route::get('/invoice/flaterwave/{txref}/{invoice_id}', [FlutterwavePaymentController::class, 'getInvociePaymentStatus'])->name('invoice.flaterwave');


Route::post('/invoice-pay-with-razorpay', [RazorpayPaymentController::class, 'invoicePayWithRazorpay'])->name('invoice.pay.with.razorpay')->middleware('XSS');
Route::get('/invoice/razorpay/{txref}/{invoice_id}', [RazorpayPaymentController::class, 'getInvociePaymentStatus'])->name('invoice.razorpay');

Route::post('/invoice-pay-with-paytm', [PaytmPaymentController::class, 'invoicePayWithPaytm'])->name('invoice.pay.with.paytm')->middleware('XSS');
Route::post('/invoice/paytm/{invoice}', [PaytmPaymentController::class, 'getInvociePaymentStatus'])->name('invoice.paytm');


Route::post('/invoice-pay-with-mercado', [MercadoPaymentController::class, 'invoicePayWithMercado'])->name('invoice.pay.with.mercado')->middleware('XSS');
Route::get('/invoice/mercado/{invoice}', [MercadoPaymentController::class, 'getInvoicePaymentStatus'])->name('invoice.mercado');


Route::post('/invoice-pay-with-mollie', [MolliePaymentController::class, 'invoicePayWithMollie'])->name('invoice.pay.with.mollie')->middleware('XSS');
Route::get('/invoice/mollie/{invoice}', [MolliePaymentController::class, 'getInvociePaymentStatus'])->name('invoice.mollie');


Route::post('/invoice-pay-with-skrill', [SkrillPaymentController::class, 'invoicePayWithSkrill'])->name('invoice.pay.with.skrill')->middleware('XSS');
Route::get('/invoice/skrill/{invoice}', [SkrillPaymentController::class, 'getInvociePaymentStatus'])->name('invoice.skrill');

Route::post('/invoice-pay-with-coingate', [CoingatePaymentController::class, 'invoicePayWithCoingate'])->name('invoice.pay.with.coingate')->middleware('XSS');
Route::get('/invoice/coingate/{invoice}', [CoingatePaymentController::class, 'getInvociePaymentStatus'])->name('invoice.coingate');


Route::post('/invoice-pay-with-stripe', [StripePaymentController::class, 'invoicePayWithStripe'])->name('invoice.pay.with.stripe')->middleware('XSS');
Route::get('/invoice/stripe/{invoice_id}', [StripePaymentController::class, 'getInvociePaymentStatus'])->name('invoice.stripe')->middleware('XSS');

Route::get('/invoice/error/{flag}/{invoice_id}', [PaymentWallController::class, 'invoiceerror'])->name('error.invoice.show');

Route::post('/invoicepayment', [PaymentWallController::class, 'invoicepay'])->name('paymentwall.invoice');
Route::post('/invoice-pay-with-paymentwall/{invoice}', [PaymentWallController::class, 'invoicePayWithPaymentWall'])->name('invoice-pay-with-paymentwall');

Route::post('/invoice-pay-with-toyyibpay', [ToyyibpayController::class, 'invoicepaywithtoyyibpay'])->name('invoice.pay.with.toyyibpay');
Route::get('/invoice/toyyibpay/{invoice}/{amount}', [ToyyibpayController::class, 'invoicetoyyibpaystatus'])->name('invoice.toyyibpay');

Route::post('/invoice-pay-with-payfast', [PayfastController::class, 'invoicepaywithpayfast'])->name('invoice-pay-with-payfast');
Route::get('/invoice/payfast/{invoice}', [PayfastController::class, 'invoicepayfaststatus'])->name('invoice.payfast');

Route::post('invoice-pay-with-bank-transfer', [BankTransferController::class, 'invoicepaywithbanktransfer'])->name('invoice.pay.with.bank.transfer');
Route::post('invoice-bank-transfer/{id}', [BankTransferController::class, 'invoicechangestatus'])->name('invoice.changestatus');

Route::post('/customer-pay-with-sspay', [SSpayController::class, 'invoicepaywithsspaypay'])->name('customer.pay.with.sspay');
Route::get('/customer/sspay/{invoice}/{amount}', [SSpayController::class, 'getInvoicePaymentStatus'])->name('customer.sspay');

Route::any('/customer-pay-with-paytab', [PaytabController::class, 'invoicepaywithpaytab'])->name('invoice-pay-with-paytab');
Route::get('/customer/paytab/{invoice}', [PaytabController::class, 'getInvoicePaymentStatus'])->name('invoice.paytab.success');

Route::any('{slug}/payment/initiate', [BenefitPaymentController::class, 'storeInitiatePayment'])->name('store.benefit.initiate');
Route::any('/store/call_back', [BenefitPaymentController::class, 'storeCall_back'])->name('store.benefit.call_back');

Route::post('{slug}/cashfree/payments/store', [CashfreeController::class, 'payWithCashfree'])->name('store.cashfree.initiate');
Route::any('store/cashfree/payments/success', [CashfreeController::class, 'storeCashfreePaymentSuccess'])->name('store.cashfreePayment.success');

Route::post('{slug}/aamarpay/payment', [AamarpayController::class, 'payWithAamarpay'])->name('store.pay.aamarpay.payment');
Route::any('aamarpay/success/store/{data}', [AamarpayController::class, 'storeAamarpaysuccess'])->name('store.pay.aamarpay.success');

Route::post('paytr/invoice/payment/{id}', [PaytrController::class, 'PayWithPaytr'])->name('paytr.invoice.payment');
Route::any('paytr/success/{data}', [PaytrController::class, 'paytrsuccessCallback'])->name('pay.paytr.success');

Route::any('invoice-with-midtrans/', [MidtransController::class, 'invoicePayWithMidtrans'])->name('invoice.with.midtrans');
Route::any('invoice-midtrans-status/', [MidtransController::class, 'getInvociePaymentStatus'])->name('invoice.midtrans.status');

Route::any('/invoice-with-xendit', [XenditPaymentController::class, 'invoicePayWithXendit'])->name('invoice.with.xendit');
Route::any('/invoice-xendit-status', [XenditPaymentController::class, 'getInvociePaymentStatus'])->name('invoice.xendit.status');

Route::post('invoice-with-yookassa/', [YooKassaController::class, 'invoicePayWithYookassa'])->name('invoice.with.yookassa');
Route::any('invoice-yookassa-status/', [YooKassaController::class, 'getInvociePaymentStatus'])->name('invoice.yookassa.status');


//paiement pro
Route::any('/invoice-with-paiementpro', [PaiementProController::class, 'invoicePayWithpaiementpro'])->name('invoice.with.paiementpro');
Route::any('/invoice-paiementpro-status/{invoice_id}', [PaiementProController::class, 'invoiceGetpaiementproStatus'])->name('invoice.paiementpro.status');

//nepalste
Route::any('/invoice-with-nepalste', [NepalstePaymnetController::class, 'invoicePayWithnepalste'])->name('invoice.with.nepalste');
Route::any('/invoice-nepalste-status', [NepalstePaymnetController::class, 'invoiceGetNepalsteStatus'])->name('invoice.nepalste.status');
Route::get('/invoice-nepalste/cancel', [NepalstePaymnetController::class, 'invoiceGetNepalsteCancel'])->name('invoice.nepalste.cancel');

//cinet pay
Route::post('/invoice-cinetpay-payment', [CinetPayController::class, 'invoicePayWithcinetpay'])->name('invoice.pay.cinetpay');
Route::get('/invoice-cinetpay-status', [CinetPayController::class, 'invoiceGetcinetpayStatus'])->name('invoice.cinetpay.status');
Route::post('/invoice/company/payment/return', [CinetPayController::class,'invoiceCinetPayReturn'])->name('invoice.cinetpay.return');
Route::post('/invoice/company/payment/notify/', [CinetPayController::class,'invoiceCinetPayNotify'])->name('invoice.cinetpay.notify');


//fedapay invoice
Route::any('/invoice-with-fedapay', [FedapayController::class, 'invoicePayWithfedapay'])->name('invoice.pay.fedapay');
Route::any('/invoice-fedapay-status', [FedapayController::class, 'invoiceGetfedapayStatus'])->name('invoice.fedapay.status');

//payhere
Route::post('/invoice-payhere-payment', [PayHereController::class, 'invoicePayWithPayHere'])->name('invoice.pay.payhere');
Route::get('/invoice-payhere-status', [PayHereController::class, 'invoiceGetPayHereStatus'])->name('invoice.payhere.status');


// --------------------------------------------------------------------------------------------------------------------------------

Route::get('change-language/{lang}', [LanguageController::class, 'changeLanquage'])->name('change.language');

Route::get('/forgot/password/{lang?}', [Auth\AuthenticatedSessionController::class, 'showLinkRequestForm'])->name('passwords.request');

// Verified middleware
Route::group(['middleware' => ['verified']], function () {

    Route::post('change-password', [UserController::class, 'updatePassword'])->name('update.password');

    //SEO Setting
    Route::post('seo-setting', [SystemController::class, 'saveseo'])->name('seo.settings');

    //Clear Cache
    Route::post('clear-cache', [SystemController::class, 'clearcache'])->name('clear.cache');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(['auth', 'XSS']);
    Route::get('profile', [UserController::class, 'profile'])->name('profile')->middleware(['auth', 'XSS']);
    Route::post('edit-profile', [UserController::class, 'editprofile'])->name('update.account')->middleware(['auth', 'XSS']);

    Route::resource('users', UserController::class)->middleware(['auth', 'XSS']);
    Route::resource('clients', ClientController::class)->middleware(['auth', 'XSS']);
    Route::resource('roles', RoleController::class)->middleware(['auth', 'XSS']);
    Route::resource('permissions', PermissionController::class)->middleware(['auth', 'XSS']);

    //User Log
    Route::get('/user-log', [UserController::class, 'userlog'])->name('userlog')->middleware(['auth', 'XSS']);
    Route::delete('/user-log-delete/{id}', [UserController::class, 'userlogDestroy'])->name('userlog.destroy')->middleware('auth', 'XSS');
    Route::get('/view-user-log/{id}', [UserController::class, 'userlogview'])->name('userlog.display')->middleware('XSS', 'auth');

    // Notification Template
    Route::get('notification_templates/{id?}/{lang?}/', [NotificationTemplatesController::class, 'index'])->name('notification_templates.index')->middleware('auth', 'XSS');
    Route::resource('notification-templates', NotificationTemplatesController::class)->middleware(
        [
            'auth',
            'XSS',
        ]
    );
    Route::get('notification-templates/{id?}/{lang?}/{type?}', [NotificationTemplatesController::class, 'index'])->name('notifications-templates.index');
    // Route::get('notification-templates-lang/{id}/{lang?}', [NotificationTemplatesController::class, 'manageNotificationLang'])->name('manage.notification.language')->middleware(['auth', 'XSS']);
    Route::get('notification-templates-lang/{id}/{lang?}', [NotificationTemplatesController::class, 'manageNotificationLang'])->name('manage.notification.language')->middleware(['auth', 'XSS']);

    Route::group(['middleware' => ['auth', 'XSS']], function () {
        //Route::get('change-language/{lang}', [LanguageController::class,'changeLanquage'])->name('change.language');
        Route::get('manage-language/{lang}', [LanguageController::class, 'manageLanguage'])->name('manage.language');
        Route::post('store-language-data/{lang}', [LanguageController::class, 'storeLanguageData'])->name('store.language.data');
        Route::get('create-language', [LanguageController::class, 'createLanguage'])->name('create.language');
        Route::post('store-language', [LanguageController::class, 'storeLanguage'])->name('store.language');
        Route::delete('destroy-language/{lang}', [LanguageController::class, 'destroyLang'])->name('destroy.language');
        Route::post('disable-language', [LanguageController::class, 'disableLang'])->name('disablelanguage')->middleware(['auth', 'XSS']);
    });

    Route::group(['middleware' => ['auth', 'XSS']], function () {
        Route::resource('systems', SystemController::class);
        Route::post('email-settings', [SystemController::class, 'saveEmailSettings'])->name('email.settings');
        Route::post('company-settings', [SystemController::class, 'saveCompanySettings'])->name('company.settings');
        Route::post('payment-settings', [SystemController::class, 'savePaymentSettings'])->name('payment.settings');
        Route::post('company-payment-settings', [SystemController::class, 'saveCompanyPaymentSettings'])->name('company.payment.settings');
        Route::post('pusher-settings', [SystemController::class, 'savePusherSettings'])->name('pusher.settings');
        Route::get('settings', [SystemController::class, 'companyIndex'])->name('settings');

        Route::post('/template-setting', [SystemController::class, 'saveTemplateSettings'])->name('template.setting');
        Route::post('/test', [SystemController::class, 'testEmail'])->name('test.email');
        Route::post('/test/send', [SystemController::class, 'testEmailSend'])->name('test.email.send');
    });

    Route::post('system-settings', [SystemController::class, 'saveSystemSettings'])->name('system.settings');
    Route::post('storage-settings', [SystemController::class, 'storageSettingStore'])->name('storage.setting.store')->middleware(['auth', 'XSS']);

    // Company side email settings

    Route::post('comapny-email-settings', [SystemController::class, 'CompanyEmailSettings'])->name('company.email.settings');

    Route::group(['middleware' => ['auth', 'XSS']], function () {
        Route::resource('leadstages', LeadstagesController::class);
        Route::any('leadstages/delete/{id}', [LeadstagesController::class, 'destroy'])->name('leadstages.destroyd');
        Route::post('/leadstages/order', [LeadstagesController::class, 'order',])->name('leadstages.order');
    });

    Route::group(['middleware' => ['auth', 'XSS']], function () {
        Route::resource('projectstages', ProjectstagesController::class);
        Route::post('/projectstages/order', [ProjectstagesController::class, 'order',])->name('projectstages.order');
    });

    Route::group(
        ['middleware' => ['auth', 'XSS',],],
        function () {
            Route::resource('leadsources', LeadsourceController::class);
        }
    );

    Route::resource('labels', LabelsController::class)->middleware(['auth', 'XSS']);
    Route::resource('productunits', ProductunitsController::class)->middleware(['auth', 'XSS']);
    Route::resource('expensescategory', ExpensesCategoryController::class)->middleware(['auth', 'XSS']);
    Route::post('/leads/order', [LeadsController::class, 'order',])->name('leads.order')->middleware(['auth', 'XSS']);
    Route::resource('leads', LeadsController::class)->middleware(['auth', 'XSS']);


    Route::group(
        ['middleware' => ['auth', 'XSS',],],
        function () {

            //Login As Company
            Route::get('home/{id}/login-with-admin', [UserController::class, 'LoginWithAdmin'])->name('login.with.admin')->middleware('auth', 'XSS');
            Route::get('login-with-admin/exit', [UserController::class, 'ExitAdmin'])->name('exit.admin')->middleware('auth', 'XSS');

            // Admin Hub

            Route::get('company-info/{id}', [UserController::class, 'CompanyInfo'])->name('company.info');
            Route::post('user-unable', [UserController::class, 'UserUnable'])->name('user.unable');

            Route::post('projects/{id}/status', [ProjectsController::class, 'updateStatus'])->name('projects.update.status');
            Route::resource('projects', ProjectsController::class);

            // Shared Project Setting
            Route::any('/projects/copy_setting/{id}', [ProjectsController::class, 'copysetting'])->name('project.copy.setting');
            Route::post('/projects/copy_settings_create/{id}', [ProjectsController::class, 'copysettingcreate'])->name('project.copy.setting.create');


            Route::get('/project/copy/{id}', [ProjectsController::class, 'copyproject'])->name('project.copy');
            Route::post('/project/copy/store/{id}', [ProjectsController::class, 'copyprojectstore'])->name('project.copy.store');

            Route::get('project-invite/{project_id}', [ProjectsController::class, 'userInvite'])->name('project.invite');
            Route::post('invite/{project}', [ProjectsController::class, 'Invite'])->name('invite');
            Route::delete('project/{project_id}/user/{id}', [ProjectsController::class, 'removeUser'])->name('project.remove.user');

            Route::get('projects/{id}/milestone', [ProjectsController::class, 'milestone'])->name('project.milestone');
            Route::post('projects/{id}/milestone', [ProjectsController::class, 'milestoneStore'])->name('project.milestone.store');
            Route::get('projects/milestone/{id}/edit', [ProjectsController::class, 'milestoneEdit'])->name('project.milestone.edit');
            Route::post('projects/milestone/{id}/update', [ProjectsController::class, 'milestoneUpdate'])->name('project.milestone.update');
            Route::delete('projects/milestone/{id}', [ProjectsController::class, 'milestoneDestroy'])->name('project.milestone.destroy');
            Route::get('projects/milestone/{id}/show', [ProjectsController::class, 'milestoneShow'])->name('project.milestone.show');

            Route::post('projects/{id}/file', [ProjectsController::class, 'fileUpload'])->name('project.file.upload');
            Route::get('projects/{id}/file/{fid}', [ProjectsController::class, 'fileDownload'])->name('projects.file.download');
            Route::delete('projects/{id}/file/delete/{fid}', [ProjectsController::class, 'fileDelete'])->name('projects.file.delete');

            Route::get('projects/{id}/taskboard', [ProjectsController::class, 'taskBoard'])->name('project.taskboard');
            Route::get('projects/{id}/taskboard/create', [ProjectsController::class, 'taskCreate'])->name('task.create');
            Route::post('projects/{id}/taskboard/store', [ProjectsController::class, 'taskStore'])->name('task.store');
            Route::get('projects/taskboard/{id}/edit', [ProjectsController::class, 'taskEdit'])->name('task.edit');
            Route::post('projects/taskboard/{id}/update', [ProjectsController::class, 'taskUpdate'])->name('task.update');
            Route::delete('projects/taskboard/{id}/delete', [ProjectsController::class, 'taskDestroy'])->name('task.destroy');
            Route::get('projects/taskboard/{id}/show', [ProjectsController::class, 'taskShow'])->name('task.show');
            Route::post('projects/order', [ProjectsController::class, 'order'])->name('taskboard.order');

            //get_event_data for task
            Route::any('/get_event_data/task', [ProjectsController::class, 'get_event_data'])->name('get_event_data.task');

            Route::post('projects/{id}/taskboard/{tid}/comment', [ProjectsController::class, 'commentStore'])->name('comment.store');
            Route::post('projects/taskboard/{id}/file', [ProjectsController::class, 'commentStoreFile'])->name('comment.file.store');
            Route::delete('projects/taskboard/comment/{id}', [ProjectsController::class, 'commentDestroy'])->name('comment.destroy');
            Route::delete('projects/taskboard/file/{id}', [ProjectsController::class, 'commentDestroyFile'])->name('comment.file.destroy');


            Route::post('projects/taskboard/{id}/checklist/store', [ProjectsController::class, 'checkListStore'])->name('task.checklist.store');
            Route::post('projects/taskboard/{id}/checklist/{cid}/update', [ProjectsController::class, 'checklistUpdate'])->name('task.checklist.update');
            Route::delete('projects/taskboard/{id}/checklist/{cid}', [ProjectsController::class, 'checklistDestroy'])->name('task.checklist.destroy');


            Route::get('projects/{id}/client/{cid}/permission', [ProjectsController::class, 'clientPermission'])->name('client.permission');
            Route::post('projects/{id}/client/{cid}/permission/store', [ProjectsController::class, 'storeClientPermission'])->name('client.store.permission');


            Route::get('timesheet', [ProjectsController::class, 'timeSheet'])->name('task.timesheetRecord');
            Route::get('timesheet/create', [ProjectsController::class, 'timeSheetCreate'])->name('task.timesheet');
            Route::post('timesheet/create', [ProjectsController::class, 'timeSheetStore'])->name('task.timesheet.store');
            Route::get('timesheet/{tid}/edit', [ProjectsController::class, 'timeSheetEdit'])->name('task.timesheet.edit');
            Route::post('timesheet/{tid}/update', [ProjectsController::class, 'timeSheetUpdate'])->name('task.timesheet.update');
            Route::delete('timesheet/{tid}/destroy', [ProjectsController::class, 'timeSheetDestroy'])->name('task.timesheet.destroy');
            Route::post('timesheet/project/task', [ProjectsController::class, 'projectTask'])->name('timesheet.project.task');

            Route::post('projects/bug/kanban/order', [ProjectsController::class, 'bugKanbanOrder'])->name('bug.kanban.order');
            Route::get('projects/{id}/bug/kanban', [ProjectsController::class, 'bugKanban'])->name('task.bug.kanban');
            Route::get('projects/{id}/bug', [ProjectsController::class, 'bug'])->name('task.bug');
            Route::get('projects/{id}/bug/create', [ProjectsController::class, 'bugCreate'])->name('task.bug.create');
            Route::post('projects/{id}/bug/store', [ProjectsController::class, 'bugStore'])->name('task.bug.store');
            Route::get('projects/{id}/bug/{bid}/edit', [ProjectsController::class, 'bugEdit'])->name('task.bug.edit');
            Route::post('projects/{id}/bug/{bid}/update', [ProjectsController::class, 'bugUpdate'])->name('task.bug.update');
            Route::delete('projects/{id}/bug/{bid}/destroy', [ProjectsController::class, 'bugDestroy'])->name('task.bug.destroy');


            Route::get('projects/{id}/bug/{bid}/show', [ProjectsController::class, 'bugShow'])->name('task.bug.show');
            Route::post('projects/{id}/bug/{bid}/comment', [ProjectsController::class, 'bugCommentStore'])->name('bug.comment.store');
            Route::post('projects/bug/{bid}/file', [ProjectsController::class, 'bugCommentStoreFile'])->name('bug.comment.file.store');
            Route::delete('projects/bug/comment/{id}', [ProjectsController::class, 'bugCommentDestroy'])->name('bug.comment.destroy');
            Route::delete('projects/bug/file/{id}', [ProjectsController::class, 'bugCommentDestroyFile'])->name('bug.comment.file.destroy');
        }
    );


    Route::post('calender/event/date', [CalenderController::class, 'dropEventDate'])->name('calender.event.date');
    Route::resource('calendar', CalenderController::class)->middleware(['auth', 'XSS']);
    Route::get('/calender', [CalenderController::class, 'calendar'])->name('task.Calender')->middleware(['auth', 'XSS']);

    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {
            Route::resource('bugstatus', BugStatusController::class);
            Route::get('bugstatus/delete/{id}', [BugStatusController::class, 'destroy'])->name('bugstatus.destroyd');
            Route::post('/bugstatus/order', [BugStatusController::class, 'order',])->name('bugstatus.order');
        }
    );

    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {
            Route::resource('invoices', InvoiceController::class);
            Route::get('invoices/{id}/products', [InvoiceController::class, 'productAdd'])->name('invoices.products.add');
            Route::get('invoices/{id}/products/{pid}', [InvoiceController::class, 'productEdit'])->name('invoices.products.edit');
            Route::post('invoices/{id}/products', [InvoiceController::class, 'productStore'])->name('invoices.products.store');
            Route::post('invoices/{id}/products/{pid}/update', [InvoiceController::class, 'productUpdate'])->name('invoices.products.update');
            Route::delete('invoices/{id}/products/{pid}', [InvoiceController::class, 'productDelete'])->name('invoices.products.delete');
            Route::post('invoices/milestone/task', [InvoiceController::class, 'milestoneTask'])->name('invoices.milestone.task');

            // Bank Transfer for invoice
            Route::get('invoices/action/{id}', [BankTransferController::class, 'action'])->name('invoices.bank.transfer.payment.action');
            Route::delete('invoices/bank-transfer/delete/{invoice_id}/{bank_transfer_id}', [BankTransferController::class, 'banktransferdestroy'])->name('invoice.payment.destroy');


            Route::get('invoices-payments', [InvoiceController::class, 'payments'])->name('invoices.payments');
            Route::get('invoices/{id}/payments', [InvoiceController::class, 'paymentAdd'])->name('invoices.payments.create');
            Route::delete('invoices/receipt/{id}/', [InvoiceController::class, 'receiptDestroyFile'])->name('invoices.file.destroy');
            Route::post('invoices/{id}/payments', [InvoiceController::class, 'paymentStore'])->name('invoices.payments.store');


            Route::get('invoice/{id}/payment/reminder', [InvoiceController::class, 'paymentReminder'])->name('invoice.payment.reminder');
            Route::get('invoice/{id}/sent', [InvoiceController::class, 'sent'])->name('invoice.sent');
            Route::get('invoice/{id}/custom-send', [InvoiceController::class, 'customMail'])->name('invoice.custom.send');
            Route::post('invoice/{id}/custom-mail', [InvoiceController::class, 'customMailSend'])->name('invoice.custom.mail');

            Route::get('/invoices/preview/{template}/{color}', [InvoiceController::class, 'previewInvoice'])->name('invoice.preview');
        }
    );


    Route::resource('taxes', TaxController::class)->middleware(['auth', 'XSS']);
    Route::get('user/{id}/plan', [UserController::class, 'upgradePlan'])->name('plan.upgrade')->middleware(['auth', 'XSS']);
    Route::get('user/{id}/plan/{pid}', [UserController::class, 'activePlan'])->name('plan.active')->middleware(['auth', 'XSS']);
    Route::resource('plans', PlanController::class)->middleware(['auth', 'XSS']);
    Route::post('/user-plans/', [PlanController::class, 'userPlan'])->name('update.user.plan')->middleware(['auth', 'XSS']);
    Route::post('/update-plan-enable', [PlanController::class, 'updateEnable'])->name('update.plan.enable')->middleware(['auth', 'XSS']);

    //Plan Trial
    Route::get('user/{id}/plan-trial', [PlanController::class, 'takeAPlanTrial'])->name('plan.trial');

    //Plan Refund
    Route::get('plan/{id}/refund', [PlanController::class, 'planRefund'])->name('order.refund');

    // Refferral Program
    Route::get('refferral-program', [ReferralController::class, 'index'])->name('refferral.program.index');
    Route::post('refferral-program-store', [ReferralController::class, 'store'])->name('refferral.program.store');
    Route::get('request-amount-send/{id}', [ReferralController::class, 'requestedAmountSent'])->name('request.amount.send');
    Route::get('request-amount-cancel/{id}', [ReferralController::class, 'requestCancel'])->name('request.amount.cancel');
    Route::post('request-amount-store/{id}', [ReferralController::class, 'requestedAmountStore'])->name('request.amount.store');
    Route::get('request-amount/{id}/{status}', [ReferralController::class, 'requestedAmount'])->name('amount.request');

    // User Login enable - disable manage
    Route::get('user-login/{id}', [UserController::class, 'LoginManage'])->name('users.login');

    // For Notification

    Route::get('/{uid}/notification/seen', [UserController::class, 'notificationSeen'])->name('notification.seen');

    // end for notification

    Route::resource('products', ProductsController::class)->middleware(['auth', 'XSS']);
    Route::resource('expenses', ExpenseController::class)->middleware(['auth', 'XSS']);
    Route::resource('payments', PaymentController::class)->middleware(['auth', 'XSS']);
    Route::resource('notes', NoteController::class)->middleware(['auth', 'XSS']);

    Route::group(['middleware' => ['auth', 'XSS']], function () {
        Route::get('/orders', [StripePaymentController::class, 'index'])->name('order.index');
        Route::get('orders/show/{id}', [StripePaymentController::class, 'show'])->name('order.show');
        Route::delete('/orders/destroy/{id}', [StripePaymentController::class, 'destroyorder'])->name('order.destroy');
        Route::post('/stripe', [StripePaymentController::class, 'stripePost'])->name('stripe.post');
        Route::get('/stripe-payment-status', [StripePaymentController::class, 'planGetStripePaymentStatus'])->name('stripe.payment.status');
    });

    // Estimation
    Route::get('/estimations/{id}/products/{pid}', [EstimationController::class, 'productEdit'])->name('estimations.products.edit')->middleware(['auth', 'XSS']);
    Route::post('/estimations/{id}/products/{pid}/update', [EstimationController::class, 'productUpdate'])->name('estimations.products.update')->middleware(['auth', 'XSS']);
    Route::delete('/estimations/{id}/products/{pid}', [EstimationController::class, 'productDelete'])->name('estimations.products.delete')->middleware(['auth', 'XSS']);
    Route::get('/estimations/{id}/products', [EstimationController::class, 'productAdd'])->name('estimations.products.add')->middleware(['auth', 'XSS']);
    Route::post('/estimations/{id}/products', [EstimationController::class, 'productStore'])->name('estimations.products.store')->middleware(['auth', 'XSS']);


    Route::get('/estimations/preview/{template}/{color}', [EstimationController::class, 'previewEstimation'])->name('estimations.preview');

    // end Estimation

    Route::get('/apply-coupon', [CouponController::class, 'applyCoupon'])->name('apply.coupon')->middleware(['auth', 'XSS']);

    Route::resource('coupons', CouponController::class)->middleware(['auth', 'XSS']);
    Route::resource('estimations', EstimationController::class)->middleware(['auth', 'XSS']);

    // Email Templates

    Route::resource('email_template', EmailTemplateController::class)->middleware(['auth', 'XSS']);
    Route::resource('email_template_lang', EmailTemplateLangController::class)->middleware(['auth', 'XSS']);
    Route::get('email_template_lang/{id}/{lang?}', [EmailTemplateController::class, 'manageEmailLangindex'])->middleware('auth','XSS')->name('manageemail.lang');
    Route::get('email_template_lang/{id}/{lang?}', [EmailTemplateController::class, 'manageEmailLang'])->name('manage.email.language')->middleware(['auth', 'XSS']);
    Route::post('email_template_store/{pid}', [EmailTemplateController::class, 'storeEmailLang'])->name('store.email.language')->middleware(['auth']);
    Route::post('email_template_status/', [EmailTemplateController::class, 'updateStatus'])->name('status.email.language')->middleware(['auth']);


    // End Email Templates
    Route::post('business-setting', [SystemController::class, 'saveBusinessSettings'])->name('business.setting');


    //Route::post('business-setting', 'SystemController@saveBusinessSettings')->name('business.setting');

    Route::post('/plan-pay-with-paypal', [PaypalController::class, 'planPayWithPaypal'])->name('plan.pay.with.paypal')->middleware('XSS');
    Route::get('/{id}/plan-get-payment-status/{price}/{coupon_id?}', [PaypalController::class, 'planGetPaymentStatus'])->name('plan.get.payment.status')->middleware('XSS');


    Route::post('/planpayment', [PaymentWallController::class, 'planpay'])->name('paymentwall')->middleware(['auth', 'XSS']);
    Route::post('/paymentwall-payment/{plan}', [PaymentWallController::class, 'planPayWithPaymentWall'])->name('paymentwall.payment')->middleware(['auth', 'XSS']);
    Route::get('/plan/error/{flag}', [PaymentWallController::class, 'planerror'])->name('error.plan.show');


    Route::post('/invoices/{id}/payment', [InvoiceController::class, 'addPayment'])->name('client.invoice.payment')->middleware(['auth', 'XSS']);

    //===================================================== payment ========================================//

    Route::get('/payment/{code}', [PlanController::class, 'payment'])->name('payment');
    Route::post('/prepare-payment', [PlanController::class, 'preparePayment'])->name('prepare.payment')->middleware(['auth', 'XSS']);
    Route::post('/avtivePlan', [PlanController::class, 'avtivePlan'])->name('avtivePlan')->middleware(['auth', 'XSS']);


    Route::get('plan_request', [PlanRequestController::class, 'index'])->name('plan_request.index')->middleware(['auth', 'XSS',]);
    Route::get('request_frequency/{id}', [PlanRequestController::class, 'requestView'])->name('request.view')->middleware(['auth', 'XSS',]);
    Route::get('request_send/{id}', [PlanRequestController::class, 'userRequest'])->name('send.request')->middleware(['auth', 'XSS',]);
    Route::get('request_response/{id}/{response}', [PlanRequestController::class, 'acceptRequest'])->name('response.request')->middleware(['auth', 'XSS',]);
    Route::get('request_cancel/{id}', [PlanRequestController::class, 'cancelRequest'])->name('request.cancel')->middleware(['auth', 'XSS',]);


    //================================= Plan Payment Gateways  ====================================//

    Route::post('/plan-pay-with-paystack', [PaystackPaymentController::class, 'planPayWithPaystack'])->name('plan.pay.with.paystack')->middleware(['auth', 'XSS']);
    Route::get('/plan/paystack/{pay_id}/{plan_id}', [PaystackPaymentController::class, 'getPaymentStatus'])->name('plan.paystack');


    Route::post('/plan-pay-with-flaterwave', [FlutterwavePaymentController::class, 'planPayWithFlutterwave'])->name('plan.pay.with.flaterwave')->middleware(['auth', 'XSS']);
    Route::get('/plan/flaterwave/{txref}/{plan_id}', [FlutterwavePaymentController::class, 'getPaymentStatus'])->name('plan.flaterwave');


    Route::post('/plan-pay-with-razorpay', [RazorpayPaymentController::class, 'planPayWithRazorpay'])->name('plan.pay.with.razorpay')->middleware(['auth', 'XSS']);
    Route::get('/plan/razorpay/{txref}/{plan_id}', [RazorpayPaymentController::class, 'getPaymentStatus'])->name('plan.razorpay');

    Route::post('/plan-pay-with-paytm', [PaytmPaymentController::class, 'planPayWithPaytm'])->name('plan.pay.with.paytm')->middleware(['auth', 'XSS']);
    Route::post('/plan/paytm/{plan}', [PaytmPaymentController::class, 'getPaymentStatus'])->name('plan.paytm')->middleware(['auth', 'XSS']);


    Route::post('/plan-pay-with-mercado', [MercadoPaymentController::class, 'planPayWithMercado'])->name('plan.pay.with.mercado')->middleware(['auth', 'XSS']);
    Route::get('/plan/mercado/{plan}', [MercadoPaymentController::class, 'getPaymentStatus'])->name('plan.mercado');


    Route::post('/plan-pay-with-mollie', [MolliePaymentController::class, 'planPayWithMollie'])->name('plan.pay.with.mollie')->middleware(['auth', 'XSS']);
    Route::get('/plan/mollie/{plan}', [MolliePaymentController::class, 'getPaymentStatus'])->name('plan.mollie');


    Route::post('/plan-pay-with-skrill', [SkrillPaymentController::class, 'planPayWithSkrill'])->name('plan.pay.with.skrill')->middleware(['auth', 'XSS']);
    Route::get('/plan/skrill/{plan}', [SkrillPaymentController::class, 'getPaymentStatus'])->name('plan.skrill');


    Route::post('/plan-pay-with-coingate', [CoingatePaymentController::class, 'planPayWithCoingate'])->name('plan.pay.with.coingate')->middleware(['auth', 'XSS']);
    Route::get('/plan/coingate/{plan}', [CoingatePaymentController::class, 'getPaymentStatus'])->name('plan.coingate');

    Route::Post('plan-pay-with-toyyibpay', [ToyyibpayController::class, 'charge'])->name('plan.pay.with.toyyibpay')->middleware(['auth', 'XSS']);
    Route::get('/plan/toyyibpay/{plan}/{coupon}/{amount}', [ToyyibpayController::class, 'status'])->name('plan.toyyibpay');

    Route::post('payfast-plan', [PayfastController::class, 'index'])->name('payfast.payment')->middleware(['auth']);
    Route::post('payfast-plan-zero', [PayfastController::class, 'payment'])->name('payfast_zero.payment')->middleware(['auth', 'XSS']);
    Route::get('payfast-plan/{success}', [PayfastController::class, 'success'])->name('payfast.payment.success')->middleware(['auth']);

    Route::post('bank-transfer', [BankTransferController::class, 'store'])->name('banktrasfer.store');
    Route::get('plan/approval/{id}/{response}', [BankTransferController::class, 'approve'])->name('plan.approve');
    Route::get('plan/reject/{id}/{response}', [BankTransferController::class, 'reject'])->name('plan.reject');

    Route::post('/sspay', [SSpayController::class, 'SspayPaymentPrepare'])->name('plan.sspaypayment');
    Route::get('sspay-payment-plan/{plan_id}/{amount}/{couponCode}', [SSpayController::class, 'SspayPlanGetPayment'])->middleware(['auth'])->name('plan.sspay.callback');

    //paytab
    Route::post('plan-pay-with-paytab', [PaytabController::class, 'planPayWithpaytab'])->middleware(['auth'])->name('plan.pay.with.paytab');
    Route::any('plan-paytab-success/', [PaytabController::class, 'PaytabGetPayment'])->middleware(['auth'])->name('plan.paytab.success');

    //benefit payment
    Route::any('/payment/initiate', [BenefitPaymentController::class, 'initiatePayment'])->name('benefit.initiate');
    Route::any('call_back', [BenefitPaymentController::class, 'call_back'])->name('benefit.call_back');

    // CashFree
    Route::post('cashfree/payments/store', [CashfreeController::class, 'cashfreePaymentStore'])->name('cashfree.payment');
    Route::any('cashfree/payments/success', [CashfreeController::class, 'cashfreePaymentSuccess'])->name('cashfreePayment.success');

    // Aamar Pay
    Route::post('/aamarpay/payment', [AamarpayController::class, 'pay'])->name('pay.aamarpay.payment');
    Route::any('/aamarpay/success/{data}', [AamarpayController::class, 'aamarpaysuccess'])->name('pay.aamarpay.success');

    // PayTR

    Route::post('/paytr/payment', [PaytrController::class, 'PlanpayWithPaytr'])->name('pay.paytr.payment');
    Route::any('/paytr/success', [PaytrController::class, 'paytrsuccess'])->name('pay.paytr.successed');

    // Midtrans

    Route::any('/midtrans', [MidtransController::class, 'planPayWithMidtrans'])->name('plan.get.midtrans');
    Route::any('/midtrans/callback', [MidtransController::class, 'planGetMidtransStatus'])->name('plan.get.midtrans.status');

    // Xendit

    Route::any('/xendit/payment', [XenditPaymentController::class, 'planPayWithXendit'])->name('plan.xendit.payment');
    Route::any('/xendit/payment/status', [XenditPaymentController::class, 'planGetXenditStatus'])->name('plan.xendit.status');

    // YooKassa Plan

    Route::any('/plan/yookassa/payment', [YooKassaController::class, 'planPayWithYooKassa'])->name('plan.pay.with.yookassa');
    Route::any('/plan/yookassa/{plan}', [YooKassaController::class, 'planGetYooKassaStatus'])->name('plan.get.yookassa.status');

    //paiementPro
    Route::any('paiementpro/payment', [PaiementProController::class, 'planPayWithpaiementpro'])->name('plan.pay.with.paiementpro');
    Route::any('paiementpro/status', [PaiementProController::class, 'planGetpaiementproStatus'])->name('paiementpro.status');

    // nepalste
    Route::post('/nepalste/payment', [NepalstePaymnetController::class, 'planPayWithnepalste'])->name('plan.pay.with.nepalste');
    Route::get('nepalste/status/', [NepalstePaymnetController::class, 'planGetNepalsteStatus'])->name('nepalste.status');
    Route::get('nepalste/cancel/', [NepalstePaymnetController::class, 'planGetNepalsteCancel'])->name('nepalste.cancel');

    //CinetPay
    Route::post('/plan/company/payment', [CinetPayController::class,'planPayWithCinetPay'])->name('plan.pay.with.cinetpay');
    Route::post('/plan/company/payment/return', [CinetPayController::class,'planCinetPayReturn'])->name('plan.cinetpay.return');
    Route::post('/plan/company/payment/notify/', [CinetPayController::class,'planCinetPayNotify'])->name('plan.cinetpay.notify');

    //Fedapay
    Route::post('fedapay/payment', [FedapayController::class, 'planPayWithFedapay'])->name('plan.pay.with.fedapay');
    Route::get('fedapay/status', [FedapayController::class, 'planGetFedapayStatus'])->name('fedapay.status');

   //PayHere
    Route::post('payhere/payment', [PayHereController::class, 'planPayWithPayHere'])->name('plan.pay.with.payhere');
    Route::any('payhere/status', [PayHereController::class, 'planGetPayHereStatus'])->name('payhere.status');






    //------------------------------------Import/Export Data Route------------------------------------

    Route::get('import/user/file', [UserController::class, 'importFile'])->name('user.file.import');
    Route::post('import/user', [UserController::class, 'import'])->name('user.import');


    Route::get('import/client/file', [ClientController::class, 'importFile'])->name('client.file.import');
    Route::post('import/client', [ClientController::class, 'import'])->name('client.import');
    Route::get('export/client', [ClientController::class, 'export'])->name('client.export');


    Route::get('import/project/file', [ProjectsController::class, 'importFile'])->name('project.file.import');
    Route::post('import/project', [ProjectsController::class, 'import'])->name('project.import');
    Route::get('export/project', [ProjectsController::class, 'export'])->name('project.export');
    Route::get('export/expense', [ExpenseController::class, 'export'])->name('expense.export');
    Route::get('export/Estimation', [EstimationController::class, 'export'])->name('Estimation.export');
    Route::get('export/timesheet', [ProjectsController::class, 'exporttimesheet'])->name('timesheet.export');
    Route::get('export/invoice', [InvoiceController::class, 'export'])->name('invoice.export');

    Route::get('{id}/bug/export', [ProjectsController::class, 'bugexport'])->name('bug.export');

    // Lead Import - Export
    Route::get('lead/export', [LeadsController::class, 'leadexport'])->name('lead.export');
    Route::get('import/lead/file', [LeadsController::class, 'leadFileImport'])->name('lead.file.import');
    route::post('import/lead', [LeadsController::class, 'leadImport'])->name('lead.import');


    //===========================================screenshort=========================================
    Route::delete('tracker/{tid}/destroy', [TimeTrackerController::class, 'Destroy'])->name('tracker.destroy');
    Route::get('time-tracker', [TimeTrackerController::class, 'index'])->name('time.tracker')->middleware(['auth', 'XSS']);
    Route::post('tracker/image-view', [TimeTrackerController::class, 'getTrackerImages'])->name('tracker.image.view');
    Route::delete('tracker/image-remove', [TimeTrackerController::class, 'removeTrackerImages'])->name('tracker.image.remove');
    Route::get('projects/time-tracker/{id}', [ProjectsController::class, 'tracker'])->name('projecttime.tracker')->middleware(['auth', 'XSS']);


    // ====================================Zoommeeting===============================================================//


    Route::post('/company-setting/saveZoomSettings', [SystemController::class, 'saveZoomSettings'])->name('setting.ZoomSettings')->middleware(['auth', 'XSS']);
    Route::resource('zoommeeting', ZoommeetingController::class)->middleware(['auth', 'XSS']);
    Route::get('/zoom/project/select/{id}', [ZoommeetingController::class, 'projectwiseuser'])->name('zoom.project.select');
    Route::get('/zoom/calender', [ZoommeetingController::class, 'calendar'])->name('zoommeeting.Calender')->middleware(['auth', 'XSS']);
    // Route::get('/zoom/calender/show', [ZoommeetingController::class,'calendarshow'])->name('zoommeeting.Calender.show')->middleware(['auth','XSS']);
    Route::any('/get_event_data', [ZoommeetingController::class, 'get_event_data'])->name('get_event_data');


    // ====================================Slack===============================================================//

    Route::post('setting/slack', [SystemController::class, 'slack'])->name('slack.setting');


    // ====================================Google Calender===============================================================//

    Route::post('setting/google-calender', [SystemController::class, 'saveGoogleCalenderSettings'])->name('google.calender.settings');


    // ====================================telegram===============================================================//

    Route::post('setting/telegram', [SystemController::class, 'telegram'])->name('telegram.setting');

    Route::any('user-reset-password/{id}', [UserController::class, 'employeePassword'])->name('user.reset');
    Route::post('user-reset-password/{id}', [UserController::class, 'employeePasswordReset'])->name('user.password.update');

    /*======================================Webhook Settings=========================================*/

    Route::get('webhook-create', [SystemController::class, 'webhooksettings'])->name('webhook.create');
    Route::post('webhook-store', [SystemController::class, 'webhookstore'])->name('webhook.store');
    Route::get('webhook-edit/{id}', [SystemController::class, 'editwebhook'])->name('webhook.edit');
    Route::post('webhook-update/{id}', [SystemController::class, 'updatewebhook'])->name('webhook.update');
    Route::delete('webhook/delete/{id}', [SystemController::class, 'webhookdestroy'])->name('webhook.destroy');
    // Route::post('webhook/response/get', [SystemController::class, 'WebhookResponse'])->name('webhooks.response.get');

    /*==================================Cookie-Consent=================================*/

    Route::post('/cookie-store', [SystemController::class, 'cookiestore'])->name('cookie.store');
    Route::any('/cookie-consent', [SystemController::class, 'CookieConsent'])->name('cookie-consent');

    /*==================================AI Module================================*/
    Route::post('/chatGPT-setting', [SystemController::class, 'ChatGPT'])->name('chatgpt.settings');
    Route::get('generate/{template_name}', [AiTemplateController::class, 'create'])->name('generate');
    Route::post('generate/keywords/{id}', [AiTemplateController::class, 'getKeywords'])->name('generate.keywords');
    Route::post('generate/response', [AiTemplateController::class, 'AiGenerate'])->name('generate.response');

    /*==================================Recaptcha====================================================*/


    Route::post('/recaptcha-settings', [SystemController::class, 'recaptchaSettingStore'])->name('recaptcha.settings.store')->middleware(['auth', 'XSS']);
    /*==========================================contracts=========================================*/

    Route::resource('contract_type', ContractTypeController::class)->middleware(['auth', 'XSS']);
    Route::resource('contracts', ContractsController::class)->middleware(['auth', 'XSS']);

    Route::post('/contract/{id}/file', [ContractsController::class, 'fileUpload',])->name('contracts.file.upload')->middleware(['auth', 'XSS']);
    Route::get('/contract/{id}/file/{fid}', [ContractsController::class, 'fileDownload',])->name('contracts.file.download')->middleware(['auth', 'XSS']);
    Route::delete('/contract/{id}/file/delete/{file_id}', [ContractsController::class, 'fileDelete',])->name('contracts.file.delete')->middleware(['auth', 'XSS']);
    Route::post('contract/{id}/contract_description', [ContractsController::class, 'contract_descriptionStore'])->name('contract.contract_description.store')->middleware(['auth']);


    Route::post('/contract/{id}/comment', [ContractsController::class, 'commentStore',])->name('comment_store.store')->middleware(['auth']);
    Route::get('/contract/{id}/comment', [ContractsController::class, 'commentDestroy',])->name('comment_store.destroy');


    Route::post('/contract/{id}/notes', [ContractsController::class, 'noteStore',])->name('note_store.store')->middleware(['auth']);
    Route::get('/contract/{id}/notes', [ContractsController::class, 'noteDestroy',])->name('note_store.destroy')->middleware(['auth']);


    Route::get('/contract/{id}', [ContractsController::class, 'copycontract'])->name('contracts.copy')->middleware(['auth', 'XSS']);
    Route::post('/contract/copy/store/', [ContractsController::class, 'copycontractstore'])->name('contracts.copy.store')->middleware(['auth', 'XSS']);


    Route::get('get-projects/{client_id}', [ContractsController::class, 'clientByProject'])->name('project.by.user.id')->middleware(['auth', 'XSS']);



    Route::get('/signature/{id}', [ContractsController::class, 'signature'])->name('signature')->middleware(['auth', 'XSS']);
    Route::post('/signaturestore', [ContractsController::class, 'signatureStore'])->name('signaturestore')->middleware(['auth', 'XSS']);


    Route::get('/contract/{id}/mail', [ContractsController::class, 'sendmailContract',])->name('send.mail.contract');
    Route::post('/contract_status_edit/{id}', [ContractsController::class, 'contract_status_edit'])->name('contract.status')->middleware(['auth', 'XSS']);


    // ===================================== Project Reports =======================================================  //

    Route::resource('/project_report', ProjectReportController::class)->middleware(['auth', 'XSS']);
    Route::post('/project_report_data', [ProjectReportController::class, 'ajax_data'])->name('projects.ajax')->middleware(['auth', 'XSS']);
    Route::post('/project_report/{id}', [ProjectReportController::class, 'show'])->name('projects_report.show')->middleware(['auth', 'XSS']);
    Route::post('/project_report/tasks/{id}', [ProjectReportController::class, 'ajax_tasks_report'])->name('tasks.report.ajaxdata')->middleware(['auth', 'XSS']);
    Route::get('export/task_report/{id}', [ProjectReportController::class, 'export'])->name('project_report.export');
});

// Iyzi Pay Plan & Invoice
Route::post('iyzipay/prepare', [IyziPayController::class, 'initiatePayment'])->name('iyzipay.payment.init');
Route::post('iyzipay/callback/plan/{id}/{amount}/{coupan_code?}', [IyziPayController::class, 'iyzipayCallback'])->name('iyzipay.payment.callback');

Route::post('/customer-pay-with-iyzipay', [IyziPayController::class, 'invoicepaywithiyzipay'])->name('customer.pay.with.iyzipay');
Route::post('iyzipay/callback/{invoice}/{amount}', [IyziPayController::class, 'getInvoiceiyzipayCallback'])->name('iyzipay.invoicepayment.callback');


// khalti payment
Route::post('plan-pay-with-khalti', [KhaltiPaymentController::class, 'planPayWithKhalti'])->name('plan.pay.with.khalti');
Route::any('plan-get-khalti-status', [KhaltiPaymentController::class, 'planGetKhaltiStatus'])->name('plan.get.khalti.status');

Route::post('/invoice-khalti-payment', [KhaltiPaymentController::class, 'invoicePayWithKhalti'])->name('invoice.with.khalti');
Route::any('/invoice-get-khalti-status',[KhaltiPaymentController::class,'getInvoicePaymentStatus'])->name('invoice.get.khalti.status');


// Ozow payment
Route::post('plan-pay-with/ozow', [OzowController::class, 'planPayWithOzow'])->name('plan.pay.with.ozow');
Route::get('plan-get-ozow-status/{plan_id}',[OzowController::class,'planGetOzowStatus'])->name('plan.get.ozow.status');

Route::post('/invoice-pay-with/ozow',[OzowController::class,'invoicePayWithOzow'])->name('invoice.pay.with.ozow');
Route::get('/invoice/ozow/{invoice_id}/',[OzowController::class,'getInvoicePaymentStatus'])->name('invoice.ozow');


// AuthorizeNet
Route::any('/plan-pay-with-authorize-net', [AuthorizeNetController::class, 'planPayWithAuthorizeNet'])->name('plan.pay.with.authorizenet');
Route::post('/plan-get-authorizenet-status',[AuthorizeNetController::class,'planPayWithAuthorizeNetData'])->name('plan.get.authorizenet.status');

Route::any('/invoice-pay-with-authorize-net', [AuthorizeNetController::class, 'invoicePayWithAuthorizeNet'])->name('invoice.pay.with.authorizenet');
Route::any('/invoice-get-authorizenet-status',[AuthorizeNetController::class,'getInvoicePaymentStatus'])->name('invoice.get.authorizenet.status');

// Tap
Route::post('plan-pay-with/tap', [TapController::class, 'planPayWithTap'])->name('plan.pay.with.tap');
Route::get('plan-get-tap-status/{plan_id}',[TapController::class,'planGetTapStatus'])->name('plan.get.tap.status');

Route::post('/invoice-pay-with/tap',[TapController::class,'invoicePayWithtap'])->name('invoice.pay.with.tap');
Route::get('/invoice/tap/',[TapController::class,'getInvoicePaymentStatus'])->name('invoice.tap');
