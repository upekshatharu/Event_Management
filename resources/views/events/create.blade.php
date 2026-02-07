<form action="{{ route('events.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name">
    <input type="date" name="date">
    <input type="text" name="location" placeholder="Location">
    <button type="submit">Save</button>
</form>