<x-layout>
    <h1>Enquiry email preview for {{ $productname }}</h1>
    <h3>To: lsi.exercise@testemail.com</h3>
    <h3>From: {{ $email }}</h3>
    <h3>Subject: Enquiry for product - {{ $productname }}</h3>
    <p>Hi,</p>
    <p>My name is {{ $username }}, enquiring on behalf of {{ $organisation }} regarding {{ $productname }}.</p>
    <p>Please get in contact using the following details so we can arrange further discussion.<p>
    <p>Email: {{ $email }}</p>
    <p>Phone: {{ $phonenumber }}</p>
    <p>Address: {{ $address }}</p>
    <p>Best regards,</p>
    <p>{{ $username }}</p>
    <button type="button" disabled>Send enquiry</button>
    <button type="button" onclick="location.href='/';">Back to home page</button>
</x-layout>