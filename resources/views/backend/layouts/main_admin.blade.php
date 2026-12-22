@include('backend.partials.header')

@include('backend.partials.navbar')

@yield('toolbar')

<!--begin::Container-->
<div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
	<!--begin::Post-->
	<div class="content flex-row-fluid" id="kt_content">
		@yield('content')
	</div>
	<!--end::Post-->
</div>
<!--end::Container-->

@include('backend.partials.footer')