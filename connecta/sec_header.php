<?php
session_start();
// ✅ Instructor access check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Instructor not logged in.";
  exit;
}
$courseId = $_SESSION['course_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['save'])) {
    require 'create_course.php';
  } elseif (isset($_POST['publish'])) {
    require 'submit_course.php';
  } elseif (isset($_POST['save_course_info'])) {
    require 'save_course_info.php';
  } elseif (isset($_POST['save_settings'])) {
    require 'save_course_settings.php';
  } elseif (isset($_POST['save_additional'])) {
    require 'save_additional_info.php';
  } elseif (isset($_POST['save_certificate'])) {
    require 'save_certificate.php';
  } elseif (isset($_POST['save_sidebar'])) {
    require 'save_sidebar_meta.php';
  } elseif (isset($_POST['save_topic'])) {
    require 'save_topic.php';
  } elseif (isset($_POST['save_lesson'])) {
    require 'save_lesson.php';
  } elseif (isset($_POST['save_quiz'])) {
    require 'save_quiz.php';
  } elseif (isset($_POST['save_quiz_settings'])) {
    require 'save_quiz_settings.php';
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Instructor Upload Course</title>
  <link rel="stylesheet" href="assets/css/course_style.css"> 
  <style>
    /* Container alignment */
.cancel-ok,
.lesson-quiz {
  display: flex;
  gap: 12px;
  margin-top: 20px;
}

/* General button style */
.cancel-ok button,
.lesson-quiz button {
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

/* Cancel button */
.cancel-ok button:first-child {
  background-color: #f2f2f2;
  color: #333;
}

.cancel-ok button:first-child:hover {
  background-color: #e0e0e0;
}

/* Ok button */
.cancel-ok button:last-child {
  background-color: #ff9800;
  color: white;
}

.cancel-ok button:last-child:hover {
  background-color: #e68900;
  transform: scale(1.02);
}

/* Lesson button */
.lesson-quiz button:first-child {
  background-color: #ffb109ff;
  color: white;
}

.lesson-quiz button:first-child:hover {
  background-color: #000000ff;
  transform: scale(1.02);
}

/* Quiz button */
.lesson-quiz .add-quiz-btn {
  background-color: #000000ff;
  color: white;
}

.lesson-quiz .add-quiz-btn:hover {
  background-color: #f8a407ff;
  transform: scale(1.02);
}
/* Certificate Setup container */
.certificate-setup {
  background-color: #f9f9f9;
  padding: 20px 25px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  margin-top: 20px;
  max-width: 600px;
}

/* Section title */
.certificate-setup h3 {
  margin-bottom: 15px;
  font-size: 20px;
  color: #333;
}

/* Label and checkbox alignment */
.certificate-setup label {
  font-weight: 600;
  margin-right: 10px;
  font-size: 15px;
  color: #444;
}

.certificate-setup input[type="checkbox"] {
  transform: scale(1.2);
  margin-right: 8px;
  cursor: pointer;
}

/* Description text */
.certificate-setup span {
  display: block;
  margin-top: 8px;
  font-size: 14px;
  color: #666;
}
  </style>
</head>
<body>

<?php include 'includes/instructor_sidebar.php'; ?>

<div class="main-content">
  <!-- Header Bar -->
  <div class="header-bar">
    <h2>Upload Course Material</h2>
    <form method="POST" action="submit_course.php" class="publish-form">
      <input type="hidden" name="course_id" value="<?= htmlspecialchars($_SESSION['course_id'] ?? '') ?>">
      <button type="submit" name="publish" class="btn btn-primary">Publish</button>
    </form>
    

  </div>

  <!-- Course Info Section -->
  <section class="info-section">
    <form method="POST" action="create_course.php" class="course-form">
      <div class="form-group">
        <label for="course_title">Course Title</label>
        <input type="text" name="title" id="course_title" required>
      </div>

      <div class="form-group">
        <label for="course_description">Course Description</label>
        <textarea name="description" id="course_description" rows="4" required></textarea>
      </div>

  <div class="radio-group">
    <input type="radio" name="course_type" value="paid" id="paid">
    <label for="paid">Paid</label>

    <input type="radio" name="course_type" value="free" id="free" checked>
    <label for="free">Free</label>
  </div>

  <!-- Amount -->
  <div id="amount-box" style="display:none;">
    <input type="number" name="amount" id="amount" placeholder="e.g. 250">
  </div>

  <p class="form-hint">Click “Save Draft” to start building your course.</p>
  <button type="submit" name="save" class="btn btn-secondary">Save Draft</button>
 
</form>
  </section>


<section class="setting-section">
  <h3>⚙️ Course Settings</h3>

  <!-- General Settings -->
  <fieldset class="settings-group">
    <legend>General</legend>

    <div class="form-group">
      <label for="student_limit">Number of Students</label>
      <input type="number" name="student_limit" id="student_limit" placeholder="Set 0 for unlimited">
    </div>

    <div class="form-group">
      <label for="skill_level">Skill Level</label>
      <select name="skill_level" id="skill_level">
        <option value="Novice">Novice</option>
        <option value="Advanced beginner">Advanced beginner</option>
        <option value="Competent">Competent</option>
        <option value="Proficient">Proficient</option>
      </select>
    </div>

    <div class="form-group">
      <label for="difficulty">Difficulty Level</label>
      <select name="difficulty" id="difficulty">
        <option value="Beginner">Beginner</option>
        <option value="Intermediate">Intermediate</option>
        <option value="Advanced">Advanced</option>
      </select>
    </div>

    <div class="form-group checkbox-group">
      <input type="checkbox" name="public_course" id="public_course" value="1">
      <label for="public_course">Make this course public. No enrollment required.</label>
    </div>

    <div class="form-group checkbox-group">
      <input type="checkbox" name="enable_qa" id="enable_qa" value="1">
      <label for="enable_qa">Enable Q&A section for the course.</label>
    </div>
  </fieldset>

  <!-- Product Settings -->
 
</section>

<?php if (empty($_SESSION['course_id'])): ?>
  <section class="course-builder">
    <p class="locked-message">Please save your course info first to unlock the builder.</p>
  </section>
<?php else: ?>
  <section class="course-builder">
    <h3 class="builder-heading">Course Builder</h3>
    <div id="topics-container" class="topics-container"></div>
    <button type="button" onclick="addTopic()" class="btn btn-warning add-topic-btn">+ Add New Topic</button>
  </section>
<?php endif; ?>


<div id="lessonModal" class="modal-overlay">
  <div class="modal-content">
    <h3 class="modal-title">Add Topic Lesson</h3>
    <form id="lessonForm" enctype="multipart/form-data">
      <div class="form-group">
        <label for="lesson_name">Lesson Name</label>
        <input type="text" name="lesson_name" id="lesson_name" required>
      </div>

      <div class="form-group">
        <label for="lesson_description">Content Description</label>
        <textarea name="lesson_description" id="lesson_description" rows="3"></textarea>
      </div>

      <div class="form-group">
        <label for="lesson_image">Upload Image</label>
        <input type="file" name="lesson_image" id="lesson_image" accept="image/*">
      </div>

      <div class="form-group">
        <label for="lesson_video">Upload Video</label>
        <input type="file" name="lesson_video" id="lesson_video" accept="video/*">
        <small class="upload-note"><a href="#"></a> | Max size: 8GB</small>
      </div>

      <div class="modal-actions">
        <button type="button" onclick="closeLessonModal()" class="btn-cancel">Cancel</button>
        <button type="submit" class="btn-save">Save Lesson</button>
      </div>
    </form>
  </div>
</div>

<div id="quizModal" class="quiz-modal-overlay">
  <div class="quiz-modal-content">
    <!-- Header with tabs and actions -->
    <div class="quiz-modal-header">
      <div class="tabs">
        <button class="tab active" onclick="showTab('question')">Question details</button>
        <button class="tab" onclick="showTab('settings')">Settings</button>
      </div>
      <div class="quiz-modal-actions">
        <span class="unsaved">Unsaved changes</span>
        <button type="button" onclick="closeQuizModal()" class="btn-cancel">Cancel</button>
        <button type="button" onclick="nextTab()" class="btn-next">Next</button>
      </div>
    </div>
    <!-- Quiz Upload Form -->
<form id="quizForm" method="POST" action="save_quiz.php">
  <!-- Hidden topic ID -->
  <input type="hidden" name="topic_id" id="quiz_topic_id"><!-- Make sure $topic_id is set -->

  <!-- Question Tab -->
  <div id="question-tab" class="tab-content active">
    <div class="quiz-form-group">
      <label for="title">Title</label>
      <input type="text" name="title" id="title" required>
    </div>

    <div class="quiz-form-group">
      <label for="question_type">Question Type</label>
      <select name="question_type" id="question_type" required>
        <option value="TrueFalse">True or False</option>
        <option value="MultipleChoice">Multiple Choice</option>
        <option value="OneWord">One Word</option>
      </select>
    </div>

    <div class="quiz-form-group">
      <label for="question_text">Question</label>
      <input type="text" name="question_text" id="question_text" required>
    </div>

    <div class="quiz-form-group">
      <label for="question_description">Description</label>
      <textarea name="question_description" id="question_description" rows="3"></textarea>
    </div>

    <div class="quiz-form-group">
      <label>Correct Answer</label>
      <div class="answer-options">
        <label><input type="radio" name="correct_answer" value="True" required> True</label>
        <label><input type="radio" name="correct_answer" value="False"> False</label>
      </div>
    </div>
  </div>

  <!-- Settings Tab -->
  <div id="settings-tab" class="tab-content">
    <h3>Question Settings</h3>

    <div class="settings-form-group">
      <label><input type="checkbox" name="answer_required" value="1" checked> Answer required</label>
    </div>

    <div class="settings-form-group">
      <label for="points">Points</label>
      <input type="number" name="points" id="points" value="1" min="0">
    </div>

    <div class="settings-form-group">
      <label><input type="checkbox" name="display_points" value="1" checked> Display Points</label>
    </div>

    <div class="settings-form-row">
      <label for="time_limit">Time Limit</label>
      <input type="number" id="time_limit" name="time_limit" min="1" required>
      <select name="time_unit" id="time_unit">
        <option value="minutes">Minutes</option>
        <option value="hours">Hours</option>
      </select>
    </div>

    <div class="settings-form-row">
      <label for="feedback_mode">Retry Attempt</label>
      <select id="feedback_mode" name="feedback_mode">
        <option value="allow">Allow retry</option>
        <option value="deny">Deny retry</option>
      </select>
      <small>Allow retake after first attempt.</small>
    </div>

    <div class="settings-form-row">
      <label for="attempts_allowed">Attempts Allowed</label>
      <input type="number" id="attempts_allowed" name="attempts_allowed" min="1" required>
    </div>

    <div class="settings-form-row">
      <label for="passing_grade">Passing Grade (%)</label>
      <input type="number" id="passing_grade" name="passing_grade" min="0" max="100" required>
    </div>

    <div class="settings-form-row">
      <label for="max_questions">Max Questions Allowed</label>
      <input type="number" id="max_questions" name="max_questions" min="1" required>
    </div>
  </div>

  <!-- Actions -->
  <div class="modal-actions bottom">
    <button type="button" onclick="closeQuizModal()" class="btn-cancel">Cancel</button>
    <button type="submit" class="btn-save">Save Quiz</button>
  </div>
 </form>
 </div>
 <!-- ✅ Now your scripts go below -->

</div>
<section class="additional-info-section">
  <div class="course-meta">
    <h3>Additional Information</h3>

    <div class="form-group">
      <label for="course_benefits">What will I learn?</label>
      <textarea name="course_benefits" id="course_benefits" rows="4" placeholder="Write course benefits. One per line."></textarea>
    </div>

    <div class="form-group">
      <label for="target_audience">Who are the target audience?</label>
      <textarea name="target_audience" id="target_audience" rows="4" placeholder="Write your target audience. One per line."></textarea>
    </div>

    <div class="form-group">
      <label>Total Course Duration</label>
      <div class="duration-fields">
        <input type="number" name="duration_hours" min="0" placeholder="Hours">
        <input type="number" name="duration_minutes" min="0" max="59" placeholder="Minutes">
      </div>
    </div>

    <input type="hidden" name="save_additional">

    <div class="form-group">
      <label for="requirements">Requirements</label>
      <textarea name="requirements" id="requirements" rows="4" placeholder="Additional requirements or instructions. One per line."></textarea>
    </div>
  </div>
</section>
<!-- intro_and_certificate -->
<div class="intro-section">
  <div class="certificate-panel">
    <h3>Course Intro Video</h3>

    <form method="post" action="submit_course.php" enctype="multipart/form-data">
      <label for="video_source">Select Video Source</label>
      <select name="video_source" id="video_source">
        <option value="">Choose source</option>
        <option value="upload">Upload from device</option>
        <option value="youtube">YouTube link</option>
        <option value="vimeo">Vimeo link</option>
      </select>

      <div id="video-upload-field" style="display:none;">
        <label for="video_file">Upload Video File</label>
        <input type="file" name="video_file" accept="video/*">
      </div>

      <!-- Optional: Add submit button -->
      <button type="submit" class="btn">Save Intro Video</button>
    </form>
  </div>
</div>


  <!-- Optional: Add file input if 'upload' is selected -->

  <hr>

<div class="certificate-setup">
  <h3>Certificate Setup</h3>

  <label for="auto_issue">Auto-issue on Completion</label>
  <input type="checkbox" name="auto_issue" id="auto_issue" value="1">
  <span>Certificates will be automatically issued to students who complete all lessons and pass the final quiz.</span>
</div>
</div>


<!-- sidebar_panel -->
<button onclick="openSidebar()" class="btn-toggle-sidebar">☰ Sidebar</button>
  <div id="sidebarPanel" class="sidebar-panel">
  <button class="close-btn" onclick="closeSidebar()">×</button>

  

  <div class="sidebar-meta">
    <h1><strong>Course</strong></h1>
    <h3>Visibility & Status</h3>

    <label for="author">Author</label>
    <input type="text" name="author" value="<?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'instructor') ? htmlspecialchars($_SESSION['first_name']) : ''; ?>" readonly>
    <hr>
    <h3>Course Categories</h3>
    <div class="category-list">
      <?php
        $categories = ['Business', 'Backend', 'CSS', 'FrontEnd', 'General', 'IT & Software', 'Fashion', 'Programming Language', 'Technology'];
        foreach ($categories as $cat) {
          echo "<label><input type='checkbox' name='categories[]' value='$cat'> $cat</label><br>";
        }
      ?>
    </div>
    <a href="#" onclick="openCategoryModal()">+ Add</a>
  </div>

  <div class="sidebar-meta">
    <h3>Tags</h3>
    <label for="tags">Add New Tag</label>
    <input type="text" name="tags" id="tags" placeholder="Separate each tag with comma or Enter">
    <div class="most-used-tags">
      <p>Most used:</p>
      <?php
        $popular_tags = ['Business', 'Backend', 'Technology', 'Design', 'Developer', 'Code'];
        foreach ($popular_tags as $tag) {
          echo "<span class='tag-suggestion'>$tag</span> ";
        }
      ?>
    </div>

    <hr>
    <h3>Featured Image</h3>
    <div class="featured-image-upload">
      <label for="featured_image">Set Featured Image</label>
      <input type="file" name="featured_image" id="featured_image" accept="image/*">
      <div class="image-actions">
        <button type="button" onclick="replaceImage()">Replace Image</button>
        <button type="button" onclick="removeImage()">Remove Featured Image</button>
      </div>
    </div>
  </div>
</div></div>

<script>

 const courseId = "<?php echo $courseId; ?>"; 
document.addEventListener('DOMContentLoaded', function () {
  const paidRadio = document.getElementById('paid');
  const freeRadio = document.getElementById('free');
  const amountBox = document.getElementById('amount-box');

  function toggleAmountBox() {
    amountBox.style.display = paidRadio.checked ? 'block' : 'none';
  }

  paidRadio.addEventListener('change', toggleAmountBox);
  freeRadio.addEventListener('change', toggleAmountBox);

  // Initialize on page load
  toggleAmountBox();
});






  let topicCount = 0;
  function addTopic() {
    topicCount++;
    const container = document.getElementById('topics-container');
    const topicHTML = `
      <form class="topic-block" id="topic-form-${topicCount}" style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;" action="save_topic.php">
        <input type="hidden" name="course_id" value="${courseId}">
        <h4>Topic ${topicCount}</h4>
        <label>Topic Title</label>
        <input type="text" name="title" required>
        <label>Description</label>
        <textarea name="description" rows="3"></textarea>
        <div id="materials-${topicCount}"></div>
        <div class="cancel-ok">
          <button type="button" onclick="clearForm(${topicCount})">Cancel</button>
          <button type="button" onclick="okSave(${topicCount})">Ok</button>
        </div>
        <div class="lesson-quiz" style="margin-left:750px">
          <button type="button" onclick="openLessonModal(${topicCount})">+ Lesson</button>
          <button type="button" class="add-quiz-btn">+ Quiz</button>
        </div>
      </form>
    `;
    container.insertAdjacentHTML('beforeend', topicHTML);
  }
  

function okSave(id) {
  const form = document.getElementById(`topic-form-${id}`);
  const formData = new FormData(form);

  fetch('save_topic.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    console.log('Server response:', response);

    if (response.includes('✅')) {
      alert(`✅ Topic ${id} saved!`);

      const match = response.match(/ID:\s*(\d+)/);
      if (match) {
        const realTopicId = match[1];

        // ✅ Update quiz button to use real topic ID
        const quizBtn = form.querySelector('.lesson-quiz button:nth-child(2)');
        quizBtn.setAttribute('onclick', `addQuiz(${realTopicId})`);
      }
    } else {
      alert(`❌ Failed to save topic ${id}. Server said: ${response}`);
    }
  })
  .catch(err => {
    alert('❌ Error saving topic.');
    console.error(err);
  });
}

document.getElementById('lessonForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.append('topic_id', currentTopicId);

  fetch('save_lesson.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      alert(data.message);
      closeLessonModal();

      const container = document.getElementById(`materials-${currentTopicId}`);
      const lessonHTML = `
        <div class="lesson-block">
          <strong>${formData.get('lesson_name')}</strong>
          <p>${formData.get('lesson_description')}</p>
        </div>
      `;
      container.insertAdjacentHTML('beforeend', lessonHTML);
    } else {
      alert('Error: ' + data.message);
      console.error(data.details);
    }
  })
  .catch(err => {
alert('Error saving lesson.');
    console.error(err);
  });
});



  function clearForm(id) {
    document.getElementById(`topic-form-${id}`).reset();
  }



  function addLesson(id) {
    const container = document.getElementById(`materials-${id}`);
    const lessonHTML = `
      <div class="lesson-block">
        <label>Lesson Title</label>
        <input type="text" name="lessons[]">
        <label>Lesson Content</label>
        <textarea name="lesson_contents[]" rows="2"></textarea>
      </div>
    `;
    container.insertAdjacentHTML('beforeend', lessonHTML);
  }

function openLessonModal(topicId) {
  currentTopicId = topicId; // ✅ Set the topic ID for saving
  document.getElementById('lessonModal').classList.add('show');
}
function closeLessonModal() {
  document.getElementById('lessonModal').classList.remove('show');
  document.getElementById('lessonForm').reset();
}

let currentTopicId = null;

function addQuiz(topicId) {
  currentTopicId = topicId;
  document.getElementById('quiz_topic_id').value = currentTopicId;
  document.getElementById('quizModal').classList.add('show');
}

function closeQuizModal() {
  document.getElementById('quizModal').classList.remove('show');
  document.getElementById('quizForm').reset();
  showTab('question');
}

function showTab(tabName) {
  document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
  document.getElementById(`${tabName}-tab`).classList.add('active');

  document.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
  document.querySelector(`.tab[onclick="showTab('${tabName}')"]`).classList.add('active');
}

function nextTab() {
  showTab('settings');
}

document.getElementById('quizForm').addEventListener('submit', function(e) {
  e.preventDefault();
console.log("Quiz will be saved to topic ID:", document.getElementById('quiz_topic_id').value);
  const formData = new FormData(this);

  fetch('save_quiz.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    console.log('Quiz response:', response);
    if (response.includes('✅')) {
      alert('✅ Quiz saved!');
      closeQuizModal();
    } else {
      alert('❌ Failed to save quiz. Server said: ' + response);
    }
  })
  .catch(err => {
    alert('❌ Error saving quiz.');
    console.error(err);
  });
});


  document.getElementById('quiz-settings-form').addEventListener('submit', function (e) {
  const grade = parseInt(document.getElementById('passing_grade').value);
  if (grade < 50) {
    alert('Passing grade must be at least 50%');
    e.preventDefault();
  }
});


function openSidebar() {
  document.getElementById('sidebarPanel').classList.add('active');
}

function closeSidebar() {
  document.getElementById('sidebarPanel').classList.remove('active');
}

document.getElementById('paid').addEventListener('change', function () {
  document.getElementById('amount-box').style.display = 'block';
});

document.getElementById('free').addEventListener('change', function () {
  document.getElementById('amount-box').style.display = 'none';
});


document.getElementById('certificate_template').addEventListener('change', function () {
  const autoIssue = document.getElementById('auto_issue');
  autoIssue.disabled = !this.files.length;
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const videoSource = document.getElementById('video_source');
  const uploadField = document.getElementById('video-upload-field');

  videoSource.addEventListener('change', function () {
    uploadField.style.display = this.value === 'upload' ? 'block' : 'none';
  });
});
</script>

</body>
</html>