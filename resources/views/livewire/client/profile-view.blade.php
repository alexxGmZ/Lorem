<div>
    <h1>Client Profile</h1>

    <p>
        <strong>Name:</strong> {{ auth()->user()->name }}
    </p>

    <p>
        <strong>Email:</strong> {{ auth()->user()->email }}
    </p>
</div>
