@extends('layouts.public')

@section('title', 'Terms of Service')
@section('heading', 'Terms of Service')
@section('meta_description', 'Information about using KJM Coffee Shop accounts, orders, payments, delivery, support, cancellations, and refunds.')
@section('intro', 'These terms summarize how the currently available KJM Coffee Shop customer features work.')

@section('content')
    <p>These pages describe the customer-facing services currently implemented in the KJM Coffee Shop website and app. They do not add payment, refund, delivery, or cancellation guarantees that are not present in the application.</p>

    <h2>Accounts</h2>
    <p>Customers can use the available sign-in methods, including email and password, Google, or Facebook through Firebase Authentication. Keep your sign-in credentials private and provide accurate account and contact information so the service can associate you with your orders and support requests.</p>

    <h2>Orders</h2>
    <p>The app supports the order types and payment options presented during checkout. Order records include item and price details, selected options, totals, and the order’s status. Delivery orders may also include the contact phone number, delivery address, destination coordinates, and customer notes supplied for that order.</p>

    <h2>Payments</h2>
    <p>Online payments use PayMongo. Payment status is recorded and updated by the application’s payment handling flow. Cash or cash-on-delivery options are available only where the app presents them. A payment attempt or provider response is not represented as successful unless the application confirms the payment.</p>

    <h2>Delivery and tracking</h2>
    <p>Delivery availability depends on the options and service area shown in the app. During an active delivery, the rider app may share the rider’s current device location to provide tracking. Tracking can be unavailable when the device cannot provide a current location or connection.</p>

    <h2>Cancellations and refunds</h2>
    <p>The app applies its existing order-status rules to cancellation requests. Some cases require staff review. Refund requests are reviewed through the existing refund workflow; approval of a request and confirmation of a successful provider refund are separate steps. These terms do not state a refund deadline or guarantee a particular outcome.</p>

    <h2>Customer support</h2>
    <p>Customers may use the support features available in the app or contact KJM Coffee Shop at <a href="mailto:jepeebrillantes1234@gmail.com">jepeebrillantes1234@gmail.com</a>.</p>

    <h2>Account and privacy requests</h2>
    <p>For account deletion or questions about personal information, see the <a href="{{ route('legal.data-deletion') }}">Data Deletion Instructions</a> and <a href="{{ route('legal.privacy-policy') }}">Privacy Policy</a>.</p>
@endsection
