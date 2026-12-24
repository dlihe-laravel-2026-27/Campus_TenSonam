<!DOCTYPE html>
<html>
<head>
    <title>Campus Kalsang</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 650px; margin: 40px auto; padding: 0 20px; background: #f8fafc; color: #1e293b; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0 14px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #2563eb; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .delete-btn { background: #ef4444; padding: 6px 12px; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Welcome to Campus Kalsang!</h1>
    <p>Post and view campus announcements below.</p>

    <div class="card">
        <form action="/notices" method="POST">
            @csrf
            <label><strong>Notice Title</strong></label>
            <input type="text" name="title" placeholder="e.g., Library Hours Extended" required>

            <label><strong>Message</strong></label>
            <textarea name="message" rows="3" placeholder="Write announcement details..." required></textarea>

            <button type="submit">Post Notice</button>
        </form>
    </div>

    @foreach($notices as $notice)
        <div class="card">
            <h3 style="margin: 0 0 6px;">{{ $notice->title }}</h3>
            <p style="margin: 0 0 12px; color: #475569;">{{ $notice->message }}</p>
            <small style="color: #94a3b8;">Posted {{ $notice->created_at->diffForHumans() }}</small>

            <form action="/notices/{{ $notice->id }}" method="POST" style="margin-top: 10px;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </div>
    @endforeach
</body>
</html>