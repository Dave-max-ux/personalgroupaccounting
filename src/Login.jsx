import { useState } from "react";

function Login({ onLogin }) {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");

  function handleSubmit(e) {
    e.preventDefault();

    if (username === "admin" && password === "1234") {
      onLogin();
    } else {
      alert("Wrong login details");
    }
  }

  return (
    <div style={{
      height: "100vh",
      display: "flex",
      justifyContent: "center",
      alignItems: "center",
      background: "#f0f4ff"
    }}>
      <form onSubmit={handleSubmit} style={{ width: 300 }}>
        <h2>Login</h2>

        <input
          placeholder="Username"
          value={username}
          onChange={(e) => setUsername(e.target.value)}
          style={{ width: "100%", padding: 10, marginBottom: 10 }}
        />

        <input
          type="password"
          placeholder="Password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          style={{ width: "100%", padding: 10, marginBottom: 10 }}
        />

        <button style={{
          width: "100%",
          padding: 10,
          background: "blue",
          color: "white",
          border: "none"
        }}>
          Login
        </button>
      </form>
    </div>
  );
}

export default Login;
