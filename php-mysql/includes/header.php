<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Home';
$active = $active ?? '';
$base = $base ?? '';
function nav_cls($k, $active) { return $k === $active ? ' class="active"' : ''; }
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title) ?> | <?= SITE_NAME ?></title>
<meta name="description" content="<?= h(SITE_TITLE) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&family=Merriweather:wght@700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<div class="topstrip">
  <div class="wrap">
    <span>Transcriptome Resource of <i>Curcuma caesia</i> Roxb. (Black Turmeric)</span>
    <span class="hide-sm">SSR Markers &middot; Primers &middot; Transcription Factors &middot; Gene Ontology</span>
  </div>
</div>
<header class="masthead">
  <div class="wrap mast-inner">
    <a class="brand" href="<?= $base ?>index.php">
      <svg class="logo" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="30" fill="#fff"/><path d="M20 10c10 8 14 14 0 22s-10 14 0 22M44 10c-10 8-14 14 0 22s10 14 0 22" stroke="#0b4fa8" stroke-width="3.4" fill="none" stroke-linecap="round"/><path d="M24 18h16M22 26h20M22 38h20M24 46h16" stroke="#5aa9ff" stroke-width="2.6" stroke-linecap="round"/></svg>
      <span>
        <strong><?= SITE_NAME ?></strong>
        <em><?= h(SITE_TITLE) ?></em>
      </span>
    </a>
    <form class="quick" action="<?= $base ?>search.php" method="get" role="search">
      <input type="search" name="q" placeholder="Quick search: ID, motif or keyword (e.g. MYB, AG, curcumin)" value="<?= h(g('q')) ?>">
      <button type="submit">Search</button>
    </form>
  </div>
  <nav class="mainnav">
    <div class="wrap">
      <button class="navtoggle" aria-label="Menu" onclick="document.body.classList.toggle('navopen')">&#9776; Menu</button>
      <ul>
        <li<?= nav_cls('about', $active) ?>><a href="<?= $base ?>index.php">About</a></li>
        <li class="dd<?= in_array($active, ['ssr','perfect','primer','tf','go','browse']) ? ' active' : '' ?>">
          <a href="<?= $base ?>ssr_search.php">Database &#9662;</a>
          <ul>
            <li><a href="<?= $base ?>ssr_search.php">SSR Search</a></li>
            <li><a href="<?= $base ?>perfect_ssr.php">Perfect SSR Search</a></li>
            <li><a href="<?= $base ?>primer_search.php">Primer Search</a></li>
            <li><a href="<?= $base ?>tf.php">Transcription Factors</a></li>
            <li><a href="<?= $base ?>go_search.php">GO Search</a></li>
            <li><a href="<?= $base ?>browse.php">Browse Transcripts</a></li>
          </ul>
        </li>
        <li<?= nav_cls('stats', $active) ?>><a href="<?= $base ?>statistics.php">Statistics</a></li>
        <li<?= nav_cls('blast', $active) ?>><a href="<?= $base ?>blast.php">BLAST</a></li>
        <li<?= nav_cls('tutorial', $active) ?>><a href="<?= $base ?>tutorial.php">Tutorial</a></li>
        <li<?= nav_cls('download', $active) ?>><a href="<?= $base ?>downloads.php">Download</a></li>
        <li<?= nav_cls('feedback', $active) ?>><a href="<?= $base ?>feedback.php">Feedback</a></li>
        <li<?= nav_cls('links', $active) ?>><a href="<?= $base ?>links.php">Links</a></li>
        <li<?= nav_cls('team', $active) ?>><a href="<?= $base ?>team.php">Team</a></li>
        <li<?= nav_cls('contact', $active) ?>><a href="<?= $base ?>contact.php">Contact Us</a></li>
      </ul>
    </div>
  </nav>
</header>
<main class="wrap main">
