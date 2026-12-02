@extends('layouts.app')

@section('title', 'Todayonly')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Todayonly</h1>
        <p>Todayonly refuses any date except today. If it is not for today, it does not belong here.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Today</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Today Tasks record.</li><li><strong>Must happen today</strong> — stored on each Today Tasks record.</li><li><strong>Order</strong> — stored on each Today Tasks record.</li><li><strong>Carried from yesterday</strong> — stored on each Today Tasks record.</li><li><strong>Note</strong> — stored on each Today Tasks record.</li></ul>
    </div>
</section>
@endsection
