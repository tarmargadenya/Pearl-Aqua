<!DOCTYPE html>
<html>
<head>
    <title>Messages - Pearl Aqua</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table { 
            border-collapse: collapse; 
            width: 80%; 
            margin: 30px auto; 
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #007bff; 
            color: white; 
        }
        a.button, button.button { 
            padding: 6px 12px; 
            background-color: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            border: none;
            cursor: pointer;
        }
        button.delete {
            background-color: #dc3545;
        }
        .message {
            text-align: center;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Submitted Contacts</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <p class="message">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>

        @forelse($contacts as $contact)
        <tr>
            <td>{{ $contact->id }}</td>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->subject }}</td>
            <td>{{ $contact->message }}</td>
            <td>
                <a href="{{ route('edit', $contact->id) }}" class="button">Edit</a>

            <form action="{{ route('delete', $contact->id) }}" method="POST" style="display:inline;">
             @csrf
             @method('DELETE')
            <button type="submit" class="button delete" onclick="return confirm('Are you sure you want to delete this contact?')">Delete</button>
            </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">No records found.</td>
        </tr>
        @endforelse
    </table>

</body>
</html>
