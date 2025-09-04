@auth
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
	<meta charset="utf-8">
	<title>داشبورد</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/bootstrap-icons-v1.11.3/bootstrap-icons.css">
	<link rel="stylesheet" href="/assets/bootstrap-v5.2.3/css/bootstrap.rtl.min.css">
	<link rel="stylesheet" href="/assets/custom.css">
	<link rel="shortcut icon" href="/img/android-chrome-512x512.png" type="image/x-icon" />
</head>

<body class="vh-100">
	<div class="row g-0">
		<!-- نوار بالا -->
		<div id="panel-content" class="col-12 position-relative">
			<div class="d-flex flex-nowrap vh-100">
				<div class="d-flex flex-column align-items-stretch w-100">
					<nav class="navbar navbar-expand-sm navbar-dark bg-primary border-bottom">
						<div class="container-fluid justify-content-start">
							<div class="text-nowrap text-truncate">
								<a class="text-white fs-5" id="sidebar-toggler" href="javascript:void(0);"><i class="bi bi-list align-middle"></i></a>
								<a class="navbar-brand fw-bold ms-1 fs-6" href="/" target="_blank">خودروی سعید</a>
							</div>
							<div class="collapse navbar-collapse">
								<ul class="navbar-nav ms-auto">
									<li class="nav-item">
										<a id="fullscreen-btn" class="nav-link" href="javascript:void(0);"><i class="bi bi-fullscreen align-middle"></i></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="javascript:void(0);" id="logout-link">
											<i class="bi bi-power align-middle"></i> خروج
										</a>
									</li>
									<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
										@csrf
									</form>
								</ul>
							</div>
						</div>
					</nav>

					<!-- عنوان صفحه -->
					<header class="bg-white border-bottom p-4 shadow-sm">
						<h2 class="m-0 text-truncate text-nowrap fw-bold w-100"><i class="bi bi-speedometer align-middle"></i> داشبورد</h2>
					</header>

					<!-- بدنه محتوا -->
					<div class="d-flex flex-column overflow-auto h-100 ">
						<div class="p-3">
							<div class="card-body shadow-lg">
								<!-- سایدبار منتقل شده به اینجا -->
								<div class="d-flex flex-column align-items-stretch bg-white w-100 shadow-sm rounded-6">
									<div class="list-group list-group-flush overflow-auto border-end">
										<a href="#" class="list-group-item list-group-item-action lh-lg active"><i class="bi bi-speedometer align-middle"></i> داشبورد</a>
										<a href="#" class="list-group-item list-group-item-action lh-lg"><i class="bi bi-person-workspace align-middle"></i> مدیران سایت</a>
										<a href="{{ route('products.index') }}" class="list-group-item list-group-item-action lh-lg"><i class="bi bi-basket align-middle"></i> محصولات</a>
										<a href="#" class="list-group-item list-group-item-action lh-lg"><i class="bi bi-file-earmark-text-fill align-middle"></i> صفحات</a>
									</div>
								</div>
							</div>
						</div>

						<!-- فوتر -->
						<footer class="p-3 bg-white border-top mt-auto w-100">
							<div class="row justify-content-lg-between justify-content-center">
								<div class="col-auto text-center">کلیه حقوق این سایت برای خودروی سعید محفوظ می‌باشد.</div>
							</div>
						</footer>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- اسکریپت‌ها -->
	<script src="/assets/jquery-3.7.1.min.js"></script>
	<script src="/assets/bootstrap-v5.2.3/js/bootstrap.bundle.min.js"></script>
	<script>
		$(document).ready(function() {
			$("#fullscreen-btn").click(function() {
				var elem = document.documentElement;
				if (document.fullscreenElement) {
					document.exitFullscreen();
				} else {
					elem.requestFullscreen();
				}
			});
			$(window).on("fullscreenchange", function() {
				$("#fullscreen-btn .bi").toggleClass("bi-fullscreen bi-fullscreen-exit");
			});
		});

		document.getElementById('logout-link').addEventListener('click', function(e) {
			e.preventDefault();
			document.getElementById('logout-form').submit();
		});
	</script>
</body>

</html>
@endauth