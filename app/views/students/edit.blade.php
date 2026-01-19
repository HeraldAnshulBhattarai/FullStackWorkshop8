@extends('layouts.master')

@section('content')
<form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
    <input name="name" value="{{ $student['name'] }}"><br><br>
    <input name="email" value="{{ $student['email'] }}"><br><br>
    <input name="course" value="{{ $student['course'] }}"><br><br>
    <button type="submit">Update</button>
</form>
@endsection
