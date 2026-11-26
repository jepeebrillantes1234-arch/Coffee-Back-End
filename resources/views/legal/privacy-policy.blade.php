@extends('layouts.public')

@section('title', 'Privacy Policy')
@section('heading', 'Privacy Policy')
@section('meta_description', 'How KJM Coffee Shop handles account, order, payment, delivery, notification, and support information.')
@section('intro', 'This page explains the customer information handled by KJM Coffee Shop features and the services used to provide them.')

@section('content')
    <p>This policy describes the information processed by the KJM Coffee Shop website and customer app based on the features currently implemented. It does not promise a fixed storage period or that every record can be erased.</p>

    <h2>Information connected to your account</h2>
    <p>Your profile may include your name, username, email address, phone number, avatar, language preference, and account status. The app supports email and password sign-in and Google and Facebook sign-in through Firebase Authentication. Laravel verifies Firebase identity tokens and stores a Firebase user ID together with account profile information. The Laravel application does not store raw Google or Facebook access tokens as part of this sign-in flow.</p>

    <h2>Orders, payments, and refunds</h2>
    <p>Order records can contain the items and options ordered, quantities, prices, totals, discounts and fees, order status, notes, contact phone number, and—when delivery is selected—the delivery address and destination coordinates.</p>
    <p>When online payment is selected, PayMongo is used for payment processing. KJM records payment-related information such as the method, amount, status, timestamps, and provider references. The application’s Laravel records do not indicate storage of full payment-card numbers.</p>
    <p>Refund requests may contain a reason, explanation, attachment references, requested and approved amounts, refund status, and provider-attempt information. Submitting a request does not itself mean that a refund has succeeded.</p>

    <h2>Delivery location and tracking</h2>
    <p>For delivery orders, the customer’s delivery address and destination coordinates may be stored with the order. For active deliveries, the rider app sends the rider device’s GPS coordinates and timestamps associated with that delivery so the customer can view tracking. Rider coordinates and the customer’s delivery destination are separate information. A routing service is used to calculate route geometry.</p>

    <h2>Notifications and support</h2>
    <p>The application stores a Firebase Cloud Messaging device token and platform for push notifications, as well as in-app notification records. Support and delivery chat can contain message text and attachment metadata or files that customers choose to send.</p>

    <h2>Why this information is used</h2>
    <p>The implemented features use this information to authenticate accounts, maintain profiles, process and track orders and payments, handle refund requests, support deliveries, send notifications, and respond to customer support conversations.</p>

    <h2>Storage and deletion</h2>
    <p>The application does not publish a fixed retention period. Account deletion may remove the account while some order, payment, refund, delivery, or related records remain. See the <a href="{{ route('legal.data-deletion') }}">Data Deletion Instructions</a> for the current deletion route and its limitations.</p>

    <div class="contact-card">
        <strong>Privacy questions</strong>
        <p>Contact <a href="mailto:jepeebrillantes1234@gmail.com">jepeebrillantes1234@gmail.com</a>.</p>
    </div>
@endsection
