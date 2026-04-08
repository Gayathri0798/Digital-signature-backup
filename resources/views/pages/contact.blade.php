@extends('layouts.master')

@section('content')

<h1 class="page-header">Contact</h1>

<div style="margin-top:25px;">
In case of any technical issues, contact

<a href="mailto:{{ Config::get('custom.support_team_email') }}?subject=Digital Signature Solution Portal - " target="_top">
{{ Config::get('custom.support_team_email') }}
</a>

</div>

@stop