@extends('layouts.master')

@section('content')
<form method="POST" action="index.php?page=store">
    <input name="name" placeholder="Name"><br><br>
    <input name="email" placeholder="Email"><br><br>
    <input name="course" placeholder="Course"><br><br>
    <button type="submit">Save</button>
</form>
@endsection
