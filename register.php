<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register</title>
  <style>
    :root{
      --bg:#f3f6f9;
      --card:#ffffff;
      --accent:#2563eb;
      --muted:#6b7280;
      --radius:12px;
      --shadow:0 6px 18px rgba(16,24,40,0.06);
      font-family:Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      background:linear-gradient(180deg, #eef2ff 0%, var(--bg) 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
    }
    .card{
      width:100%;
      max-width:400px;
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      padding:28px;
    }
    h1{
      margin:0 0 8px 0;
      font-size:20px;
      color:#0f172a;
    }
    p.lead{
      margin:0 0 20px 0;
      color:var(--muted);
      font-size:13px;
    }
    label{
      display:block;
      font-size:13px;
      color:#374151;
      margin-bottom:8px;
    }
    .field{
      margin-bottom:14px;
    }
    input, select{
      width:100%;
      padding:10px 12px;
      border:1px solid #e6e9ef;
      border-radius:8px;
      font-size:14px;
      outline:none;
      transition:box-shadow .12s, border-color .12s;
      background:#fff;
    }
    input:focus, select:focus{
      border-color:var(--accent);
      box-shadow:0 6px 18px rgba(37,99,235,0.08);
    }
    button[type="submit"]{
      width:100%;
      background:var(--accent);
      color:white;
      border:0;
      padding:10px 16px;
      border-radius:10px;
      font-weight:600;
      cursor:pointer;
      font-size:14px;
      margin-top:6px;
    }
    button[type="submit"]:hover{transform:translateY(-1px)}
  </style>
</head>
<body>
  <main class="card">
    <h1>Register</h1>
    <p class="lead">Fill in the form to create an account.</p>

    <form action="#" method="post">
      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text"  />
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email"  />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password"  />
      </div>

      <div class="field">
        <label for="department">Department</label>
        <select id="department" name="department">
          <option value="">-- Select Department --</option>
          <option value="IT">IT</option>
          <option value="HR">HR</option>
          <option value="Finance">Finance</option>
          <option value="Marketing">Marketing</option>
        </select>
      </div>

      <button type="submit">Register</button>
    </form>
  </main>
</body>
</html>
