<!DOCTYPE html>
<html>
<head>
    <title>Edit Message - Pearl Aqua</title>
    <style>
        form { width: 400px; margin: 40px auto; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Edit Contact</h2>

    <form action="{{ route('update', $contact->id) }}" method="POST">
    @csrf
    @method('PATCH') 

    <label>Name:</label>
    <input type="text" name="name" value="{{ $contact->name }}" required>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $contact->email }}" required>

    <label>Subject:</label>
    <input type="text" name="subject" value="{{ $contact->subject }}">

    <label>Message:</label>
    <textarea name="message">{{ $contact->message }}</textarea>

    <button type="submit">Update</button>
</form>

</body>
</html>
