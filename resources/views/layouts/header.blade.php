<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>my personal website</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>



<header>
    <h1 style="text-align: center">my personal website</h1>
</header>

<nav>
    <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : ''}}">
            <a href="/beranda">beranda</a>
        </li>
        <li class="{{ request()->routeIs('datadiri') ? 'active' : ''}}">
            <a href="/datadiri">datadiri</a>
        </li>
        <li class="{{ request()->routeIs('aktivitas') ? 'active' : ''}}">
            <a href="/aktivitas">aktivitas</a>
        </li>
        <li class="{{ request()->routeIs('kontak') ? 'active' : ''}}">
            <a href="/kontak">kontak</a>
        </li>
    </ul>
</nav>

<style>
    nav ul{
        list-style-type: none;
        padding: 0;
        display: flex;
        gap: 20px;
    }
    nav ul li a {
        text-decoration:none;
        color:black;
    }
    nav ul li.active a {
        font-weight: bold;
        color:blue
    }
</style>