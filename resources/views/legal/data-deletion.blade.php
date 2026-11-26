@extends('layouts.public')

@section('title', 'Data Deletion Instructions')
@section('heading', 'Data Deletion Instructions')
@section('meta_description', 'How to contact KJM Coffee Shop about account deletion or deletion of eligible personal information.')
@section('intro', 'Contact KJM Coffee Shop to request account deletion or deletion of eligible personal information.')

@section('content')
    <h2>Request deletion by email</h2>
    <p>Email <a href="mailto:jepeebrillantes1234@gmail.com">jepeebrillantes1234@gmail.com</a> to request deletion of your account or eligible personal information. A request may require identity verification so that an account is not deleted or changed by someone else. Do not include your password, Firebase or Sanctum token, payment-card details, or other login credentials in your message.</p>
    <p>This email address provides a way to contact support; it is not an automated deletion callback or an automated request-processing system. No deletion completion timeframe is promised here.</p>

    <h2>Existing in-app API deletion</h2>
    <p>The application also has an authenticated API operation at <code>DELETE /api/v1/profile</code>. It requires a valid Sanctum-authenticated session and the current account password. The existing operation removes the account’s avatar file, revokes that account’s Sanctum tokens, and attempts to delete the account record.</p>
    <p>Because the endpoint requires the current password, customers who signed in only through Google or Facebook may need to contact support instead. Those accounts use Firebase sign-in and may not have a password that they know for this API check.</p>

    <h2>Records that may remain</h2>
    <p>Account deletion does not guarantee that every associated record is erased. Orders can remain with the account reference removed and may retain order-specific information such as the phone number, delivery address, destination coordinates, and order details. Payment and delivery records related to orders may also remain. Refund history has database relationships that can prevent deleting an account with associated refund requests. Some other records are configured to be removed when an account is deleted.</p>
    <p>For these reasons, do not assume that deleting an account deletes every order, payment, refund, delivery, or related record. Contact support to ask about a specific eligible personal-information request.</p>

    <div class="contact-card">
        <strong>Account or data deletion requests</strong>
        <p><a href="mailto:jepeebrillantes1234@gmail.com">jepeebrillantes1234@gmail.com</a></p>
    </div>
@endsection
