<h2>Create Wablas Device</h2>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<form method="POST" action="{{ route('wablas.create') }}">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name" required><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" required><br>

    <label>Periode:</label><br>
    <select name="periode">
        <option value="monthly">Monthly</option>
        <option value="weekly">Weekly</option>
    </select><br>

    <label>Product:</label><br>
    <select name="product">
        <option value="free">Free</option>
        <option value="pro">Pro</option>
    </select><br>

    <button type="submit">Create Device</button>
</form>
