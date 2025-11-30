<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Career Counselling Forum</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background-color: #f8f9fa;
      color: #333;
    }

    header {
      background-color: gray;
      color: white;
      text-align: center;
      padding: 2rem 1rem;
    }

    header h1 {
      margin: 0;
      font-size: 2.2rem;
    }

    nav {
      background-color: #949494ff;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
    }

    nav a {
      color: white;
      text-decoration: none;
      padding: 1rem 1.5rem;
      display: block;
      font-weight: 500;
    }

    nav a:hover {
      background-color: #536880ff;
    }

    main {
      max-width: 1000px;
      margin: 2rem auto;
      padding: 1rem;
    }

    section {
      background: white;
      border-radius: 8px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    section h2 {
      color:  #000000ff;
    }

    .careers {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.2rem;
      margin-top: 1rem;
    }

    .career-card {
      background-color: #f1f5ff;
      padding: 1rem;
      border-radius: 6px;
      border-left: 5px solid #949494ff;
      transition: 0.2s ease;
    }

    .career-card:hover {
      background-color: #e6efff;
      transform: translateY(-3px);
    }

    .forum {
      margin-top: 1.5rem;
    }

    textarea, input {
      width: 100%;
      padding: 0.7rem;
      margin-top: 0.5rem;
      font-size: 1rem;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #949494ff;
      color: black;
      border: none;
      padding: 0.7rem 1.5rem;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 0.5rem;
      font-size: 1rem;
    }

    button:hover {
      background-color: #e8e8e8;
    }

    .post {
      background: #f9fbff;
      border-left: 5px solid #949494ff;
      margin-top: 1rem;
      padding: 1rem;
      border-radius: 6px;
    }

    footer {
      text-align: center;
      padding: 2rem;
      color: #777;
      background-color: #f0f0f0;
      margin-top: 2rem;
    }
  </style>
</head>
<body>
  <header>
    <h1>Career Counselling Forum</h1>
    <p>Helping Secondary School Students Discover Their Future Paths</p>
  </header>

  <nav>
    <a href="#about">About</a>
    <a href="#careers">Career Paths</a>
    <a href="#forum">Discussion Forum</a>
  </nav>

  <main>
    
    <section id="about">
      <h2>About the Forum</h2>
      <p>
        Welcome to the <strong>Career Counselling Forum</strong> — an online space for secondary school students to learn about
        different careers, ask questions, and get guidance. Explore career paths, discover your interests, and join
        discussions with peers who share your dreams.
      </p>
    </section>

    
    <section id="careers">
      <h2>Popular Career Paths</h2>
      <div class="careers">
        <div class="career-card">
          <h3>Medicine</h3>
          <p>Study biology, chemistry, and physics. Careers include doctors, surgeons, nurses, and medical researchers.</p>
        </div>
        <div class="career-card">
          <h3>Engineering</h3>
          <p>Involves problem-solving and innovation. Branches include civil, electrical, mechanical, and software engineering.</p>
        </div>
        <div class="career-card">
          <h3>Law</h3>
          <p>Focuses on justice, rights, and advocacy. Careers include lawyers, judges, and legal advisors.</p>
        </div>
        <div class="career-card">
          <h3>Education</h3>
          <p>For those who enjoy teaching and mentoring others. Includes teachers, counselors, and education administrators.</p>
        </div>
        <div class="career-card">
          <h3>Information Technology</h3>
          <p>Involves coding, cybersecurity, and digital innovation. Careers include web developers, software engineers, and analysts.</p>
        </div>
        <div class="career-card">
          <h3>Creative Arts</h3>
          <p>Includes careers in music, painting, design, and film. Perfect for students with strong artistic expression.</p>
        </div>
      </div>
    </section>

    <section id="forum">
      <h2>Discussion Forum</h2>
      <p>Ask questions or share your thoughts about any career path below.</p>

      <div class="forum">
        <input type="text" id="username" placeholder="Your name..." />
        <textarea id="message" placeholder="Share your thoughts or ask a question..."></textarea>
        <button id="postBtn">Post Message</button>

        <div id="posts"></div>
      </div>
    </section>
  </main>

  <footer>
    © 2025 Renaissance Career Counselling Forum. All rights reserved.
  </footer>

  <script>
    const postBtn = document.getElementById("postBtn");
    const postsDiv = document.getElementById("posts");
    const usernameInput = document.getElementById("username");
    const messageInput = document.getElementById("message");

    const posts = [];

    postBtn.addEventListener("click", () => {
      const name = usernameInput.value.trim();
      const message = messageInput.value.trim();

      if (!name || !message) {
        alert("Please enter both your name and message.");
        return;
      }

      const post = {
        name: name,
        message: message,
        time: new Date().toLocaleString()
      };

      posts.unshift(post); // Add to top of list
      displayPosts();

      usernameInput.value = "";
      messageInput.value = "";
    });

    function displayPosts() {
      postsDiv.innerHTML = posts
        .map(
          (p) => `
          <div class="post">
            <strong>${p.name}</strong> <small>(${p.time})</small>
            <p>${p.message}</p>
          </div>`
        )
        .join("");
    }
  </script>
</body>
</html>
