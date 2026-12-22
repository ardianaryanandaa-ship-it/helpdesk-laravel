<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: MetronicProduct Version: 8.2.9
Purchase: https://1.envato.market/Vm7VRE
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="id">
	<!--begin::Head-->
	<head>
		<title>Helpdesk - Pusat Bantuan</title>
		<meta charset="utf-8" />
		<meta name="description" content="Pusat bantuan untuk menyampaikan kendala, mengajukan permintaan layanan, dan memantau tindak lanjut helpdesk." />
		<meta name="keywords" content="helpdesk, pusat bantuan, dukungan teknis, tiket bantuan, layanan IT, laporan kendala" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="id_ID" />
		<meta property="og:type" content="website" />
		<meta property="og:title" content="Helpdesk - Pusat Bantuan" />
		<meta property="og:description" content="Sampaikan kendala dan permintaan layanan melalui satu pintu helpdesk." />
		<meta property="og:url" content="{{ url('/') }}" />
		<meta property="og:site_name" content="Helpdesk" />
		<link rel="canonical" href="{{ url('/') }}" />
		<link rel="shortcut icon" href="<?= asset('assets/media/logos/favicon.ico') ?>" />
		<!--begin::Fonts(mandatory for all pages)-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" />
		<!--end::Fonts-->
		<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
		<link href="<?= asset('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
		<link href="<?= asset('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
		<!--end::Global Stylesheets Bundle-->
		<script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" class="bg-body position-relative" style="background-color: #f8fbff; background-image: url('{{ asset('assets/media/svg/misc/contour-lines.svg') }}'), radial-gradient(circle at 12% 18%, rgba(13, 110, 253, 0.07), transparent 28%), radial-gradient(circle at 88% 68%, rgba(25, 135, 84, 0.06), transparent 26%); background-position: center center; background-size: cover, 100% 100%, 100% 100%; background-repeat: no-repeat; background-attachment: fixed;">
		<!--begin::Theme mode setup on page load-->
		<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>
		<!--end::Theme mode setup on page load-->
		<!--begin::Main-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root">