<?php

use App\Http\Controllers\API\SalesController;
use App\Http\Controllers\API\TransactionController;
use App\Http\Controllers\APP\AppAuthController;
use App\Http\Controllers\APP\AppTransactionController;
use App\Http\Controllers\APP\WalletController;
use App\Http\Controllers\EtheroneController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\USSD\USSDHandlerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CodeController;
use App\Http\Controllers\InMessageController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\MessagesController;
//use App\Http\Controllers\API\OutMessageController;
use App\Http\Controllers\API\TrainedController;
use App\Http\Controllers\USSD\UssdController;
use App\Http\Controllers\APP\CustomerAppController as CustomerAppController;
use App\Http\Controllers\SendMessagesController;
use App\Http\Controllers\API\AggregationController;
use App\Http\Controllers\API\PaymentsController;
use App\Http\Controllers\API\EventController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//Mobile Authentication Routes
Route::post('/validate/user/phone', [AppAuthController::class, 'validateCustomer']);
Route::post('/request/user/otp', [AppAuthController::class, 'requestUserOTP']);
Route::post('/validate/user/otp', [AppAuthController::class, 'validateUserOTP']);
Route::post('/login/user', [AppAuthController::class, 'loginUser']);
Route::post('/profile', [WalletController::class, 'getProfile']);
Route::post('/pin/reset/{phone}', [AppAuthController::class, 'resetCustomerPIN']);




//Wallet Routes

Route::post('/wallet/balance', [WalletController::class, 'getWalletBalance']);
Route::post('/wallet/transfer', [AppTransactionController::class, 'createWalletTransfer']);
Route::post('/wallet/withdraw', [AppTransactionController::class, 'createWalletWithdraw']);

Route::post('/etherone/callback', [EtheroneController::class, 'callback']);

//Transaction Routes
Route::get('/fetch/products', [AppTransactionController::class, 'fetchProducts']);
Route::get('/transactions', [AppTransactionController::class, 'getTransactions']);
Route::get('/transactions/user/{user_reference}', [AppTransactionController::class, 'getTransactionsByUser']);

//Mobile App Routes
Route::post('/register/customer', [CustomerAppController::class, 'registerCustomer']);
Route::post('/validate/otp', [CustomerAppController::class, 'validateOtp']);
Route::post('/user/login', [CustomerAppController::class, 'loginCustomer']);
Route::post('/set/password', [CustomerAppController::class, 'setCustomerPassword']);
Route::post('/customer/reset/password', [CustomerAppController::class, 'resetCustomerPassword']);
Route::post('/validate/voucher', [CustomerAppController::class, 'validateVoucher']);
Route::get('/user/vouchers', [CustomerAppController::class, 'customerVoucher']);
Route::post('/user/withdraw', [CustomerAppController::class, 'customerWithdraw']);
Route::get('/user/withdraws', [CustomerAppController::class, 'getCustomerWithdraw']);
Route::post('/customer/feedback', [CustomerAppController::class, 'customerFeedback']);


//Dealer Routes
Route::post('/sub-dealer/create', [WalletController::class, 'createSubDealer']);
Route::post('/app/staff/create', [WalletController::class, 'createStaff']);
Route::get('/app/staff/status/{id}', [WalletController::class, 'manageStaffStatus']);
Route::get('/dealer/staff', [WalletController::class, 'getDealerStaff']);



//Route::get('/import/painters', [TrainedController::class, 'importPainterArray']);
//Route::get('/getPhoneNumbers', [SendMessagesController::class, 'getPhoneNumbers']);
//Route::get('/AbbeyPhoneNumbers', [SendMessagesController::class, 'AbbeyPhoneNumbers']);

Route::get('/dashboard/summary', [AggregationController::class, 'DashboardSummaries']);


//
Route::post('/receive/message', [InMessageController::class, 'receiveMessage']);
Route::post('/receive/ussd', [UssdController::class, 'UssdProcessor']);
Route::post('/at/ussd', [USSDHandlerController::class, 'handler']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
});

Route::middleware('auth:sanctum')->group(function () {

    Route::resource('products', ProductController::class);
    Route::get('/products/check-code/{code}', [ProductController::class, 'checkProductCode']);


    //User Routes
    Route::resource('users', UserController::class);
    Route::post('/users/reset-password', [AuthController::class, 'resetPassword']);

    //Customer Routes
    Route::resource('customers', CustomerController::class);
    Route::get('customers/find/{id}', [CustomerController::class, 'show']);
    Route::get('customer/delete/{id}', [MessagesController::class, 'destroy']);
    Route::get('/customer/update/status/{id}/{status}', [CustomerController::class, 'changeCustomerStatus']);

    //Code Routes
    Route::resource('codes', CodeController::class);
    Route::post('codes/generate', [CodeController::class, 'generateCodes']);
    Route::get('codes/count', [CodeController::class, 'CodesCount']);
    Route::get('codes/product/{product_id}', [CodeController::class, 'getProductCodes']);

    //Dealer Routes
    Route::post('dealer/create', [UserController::class, 'registerDealer']);
    Route::get('dealers', [UserController::class, 'getDealers']);
    Route::get('dealers/list', [UserController::class, 'getDealersList']);
    Route::get('dealer/{id}', [UserController::class, 'getDealer']);
    Route::get('dealer/status/{id}/{status}', [UserController::class, 'updateDealerStatus']);
    Route::get('dealer/delete/{id}', [UserController::class, 'deleteDealer']);
    Route::get('dealer/transactions/{id}', [UserController::class, 'getDealerTransactions']);

    //Staff Routes
    Route::post('staff/create', [StaffController::class, 'registerStaff']);
    Route::get('staff/status/{id}', [StaffController::class, 'updateStaffStatus']);
    Route::delete('staff/delete/{id}', [StaffController::class, 'deleteStaff']);

    Route::get('messages/incoming', [MessagesController::class, 'getInMessages']);
    Route::get('messages/incoming/user/{id}', [MessagesController::class, 'getUserInMessage']);

    Route::get('messages/outgoing', [MessagesController::class, 'getOutMessages']);

    Route::resource('trained', TrainedController::class);

    Route::get('payments', [PaymentsController::class, 'getPayments']);

    //Sales routes
    Route::post('sales', [SalesController::class, 'store']);
    Route::get('sales', [SalesController::class, 'index']);
    Route::get('sales/{id}', [SalesController::class, 'show']);
    Route::post('sales/upload', [SalesController::class, 'uploadSalesFile']);
    Route::get('sales/dealer/{id}', [SalesController::class, 'getDealerSales']);


    //Transactions routes
    Route::post('transactions', [TransactionController::class, 'createTransaction']);
    Route::get('transactions', [TransactionController::class, 'getTransactions']);
    Route::get('transactions/user/{id}', [TransactionController::class, 'getTransactionsByUser']);
    Route::get('transactions/initiator/{id}', [TransactionController::class, 'getTransactionsByInitiator']);


    // Event Routes
    Route::resource('events', EventController::class);
    Route::post('events/search-customers', [EventController::class, 'searchCustomers']);
    Route::get('events/{event}/attendance-report', [EventController::class, 'attendanceReport']);
    Route::post('events/{event}/attendance', [EventController::class, 'markAttendance']);


});
