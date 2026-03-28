
<form action="/student/update" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" placeholder="Enter Name">
    <button type="submit">Update</button>
</form>