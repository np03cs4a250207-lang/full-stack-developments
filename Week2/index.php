<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>E-Learning Platform</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<?php
	require_once 'functions.php';
	$courses = [
					["title" => "Content Writing", "lessons" => 12, "rating" => 4, "type" => "Data Research"],
					["title" => "Content Writing", "lessons" => 12, "rating" => 1, "type" => "Data Research"],
					["title" => "Content Writing", "lessons" => 12, "rating" => 4, "type" => "Data Research"],
					["title" => "Content Writing", "lessons" => 12, "rating" => 3, "type" => "Data Research"],
					["title" => "Content Writing", "lessons" => 12, "rating" => 5, "type" => "Data Research"],
					["title" => "Content Writing", "lessons" => 12, "rating" => 2, "type" => "Data Research"],
				];		
	$featuredCourses = getFeaturedCourse($courses);
	$summaryCourses = getCourseSummary($courses);
	$totalLessons = getTotalLessons($courses);
?>

	<div class="body-container">
		<header class="header-container">
			<h1>Education</h1>
			<nav class="nav-container">
				<ul class="nav-links">
					<a href="#" class="links">Dashboard</a>
					<a href="#" class="links">My Course</a>
					<a href="#" class="links">My Classes</a>
					<a href="#" class="links">Messages</a>
					<a href="#" class="links">Calendar</a>
					<a href="#" class="links">Settings</a>
				</ul>
			</nav>
		</header>
		<main class="main-container">
			<section class="main-content-container">
				<h2>Welcome Abinash</h2>
				<section class="course-content-container">
					<h3>New Courses</h3>
					<div class="course-container">
						<?php foreach($featuredCourses as $course) { ?>
							<article class="course-details">
								<div>
									<div>
										<h4>Content Writing</h4>
										<p>12 Lessons</p>
									</div>
									<div>
										<div>
											<p>Rate</p>
											<p></p>
										</div>
										<div>
											<p>Type</p>
											<p></p>
										</div>
									</div>
								</div>
							</article>
						<?php } ?>

<!-- 						<article class="course-details">
							<div>
								<div>
									<h2>Content Writing</h2>
									<h4>Lessons</h4>
								</div>
								<div>
									<div>
										<h4>Rate</h4>
										<p></p>
									</div>
									<div>
										<h4>Type</h4>
										<p></p>
									</div>

								</div>
							</div>
						</article>
						<article class="course-details">
						<div>
							<div>
								<h2>Content Writing</h2>
								<h4>Lessons</h4>
							</div>
							<div>
								<div>
									<h4>Rate</h4>
									<p></p>
								</div>
								<div>
									<h4>Type</h4>
									<p></p>
								</div>

							</div>
						</div>
						</article>
						<article class="course-details">
							<div>
								<div>
									<h2>Content Writing</h2>
									<h4>Lessons</h4>
								</div>
								<div>
									<div>
										<h4>Rate</h4>
										<p></p>
									</div>
									<div>
										<h4>Type</h4>
										<p></p>
									</div>
								</div>
							</div>
						
						</article> -->
					</div>	
				</section>

				<section class="main-schedule-container">
					<h3>Daily Schedule</h3>
					<div class="schedule-container">
						<label for="Course1">Select the course1</label>
						<select name="course1" id="course1">
							<option value="Design system">Design system</option>
							<option value="Lecture class">Lecture class</option>
							
					        </select>
					</div>
					<div class="schedule-container">
							<label for="Course2">Select the course2</label>
						<select name="course2" id="course2">
							<option value="Design system">Design system</option>
							<option value="Lecture class">Lecture class</option>
					</div>
					<div class="schedule-container">
						<label for="Course3">Select the course3</label>
						<select name="course3" id="course3">
							<option value="Design system">Design system</option>
							<option value="Lecture class">Lecture class</option>
					</div>
				</section>

				<section>
					<h3>Course Summaries</h3>
					<?php foreach($summaryCourses as $summary) { ?>
						<article>
							<h4><? $summary; ?></h4>
						</article>
					<?php } ?>
				</section>


				<section class="main-taking-container">
					<h3>Course You're Talking</h3>
					<div class="course-taking-container">
						<div>Icons</div>
						<div>
							<p>3D Design Course</p>
							<p>youtube</p>
						</div>
						<div>
							<p>Remaining</p>
							<p>5h 01min</p>
						</div>
						<div>
							<p>80%/p>
						</div>
					</div>
					<div class="course-taking-container">
						<div>Icons</div>
						<div>
							<p>java/p>
							<p>youtube/p>
						</div>
						<div>
							<p>Remaining</p>
							<p>6h 4min</p>
						</div>
						<div>
							<p>75%</p>
						</div>
					</div>
				</section>

				<section>
					<video width="640" height="360" controls poster="thumbnail.jpg">
  						<source src="Duke.mp4" type="video/mp4">
						<source src="video.mpeg" type="video/mpeg">
						Your browser does not support the video tag.
					</video>
				</section>
			</section>			

			<aside class="side-container">
				<input type="text" name="search-bar">
				<section class="side-content-container">
					<h3>Assigments</h3>
					<div>
						<p>Do it well</p>
						<p>02, July, 10:30 AM</p>
					</div>
					<div>
						<p>In progress</p>
					</div>
				</section>
				<section class="side-content-container">
					<h3>Assigments</h3>
					<div>
						<p>Methods of data</p>
						<p>02, July, 10:30 AM</p>
					</div>
					<div>
						<p>In progress</p>
					</div>
				</section>
				<div>
					<p>Total Lessons: <?php echo $totalLessons; ?></p>
				</div>
				<section>
					<audio controls>
					  <source src="Duke.mp3" type="audio/mpeg">
					  <source src="audio-file.ogg" type="audio/ogg">
					  Your browser does not support the audio element.
					</audio>
				</section>
			</aside>
		</main>
		<footer>
			
		</footer>
			
	</div>
	

</body>
</html>