<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirm Delete</title>
</head>
<body>
    <h2>Confirm delete</h2>

    <p>Are you sure you want to delete the following contact?</p>

    <ul>
        <li><strong>ID:</strong> {{ $contact->id }}</li>
        <li><strong>Name:</strong> {{ $contact->name }}</li>
        <li><strong>Email:</strong> {{ $contact->email }}</li>
        <li><strong>Subject:</strong> {{ $contact->subject }}</li>
        <li><strong>Message:</strong> {{ $contact->message }}</li>
    </ul>

    <form method="POST" action="{{ route('delete', $contact->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('This cannot be undone. Delete?')">Yes — Delete</button>
       
    </form>
</body>
</html>
