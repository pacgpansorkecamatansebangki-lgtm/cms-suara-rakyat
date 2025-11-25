<?php
require 'inc/config.php';
require 'inc/functions.php';

$posts = load_posts();

// simple routing: show post by ?slug= or list
$slug = $_GET['slug'] ?? null;
if ($slug) {
    $post = find_post_by_slug($posts, $slug);
    if (!$post) { http_response_code(404); echo "<h1>404 - Tidak ditemukan</h1>"; exit; }
    include 'templates/post.php';
    exit;
}
include 'templates/home.php';
