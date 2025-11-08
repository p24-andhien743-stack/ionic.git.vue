// src/api.js
import axios from "axios";

const baseURL = "http://localhost/JsonPlaceHolder/server/api.php"; // ubah sesuai path api kamu

const api = axios.create({
  baseURL,
  headers: {
    "Content-Type": "application/json"
  },
  // jangan set Authorization statically; setnya per-request dari localStorage
});

// Interceptor untuk menambahkan Authorization header jika ada token
api.interceptors.request.use(config => {
  const token = localStorage.getItem("loginToken");
  if (token) {
    // token sekarang adalah id_login
    config.headers["Authorization"] = `Bearer ${token}`;
  }
  return config;
}, error => Promise.reject(error));

export default api;
