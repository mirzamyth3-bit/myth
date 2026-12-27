<?php
class PageController
{
    public function __construct($conn) {}

    public function home() {
        view("home");
    }

    public function gallery() {
        $photos = glob("public/images/*.{jpg,jpeg,png,svg}", GLOB_BRACE);
        view("gallery", ["photos" => $photos]);
    }
}
