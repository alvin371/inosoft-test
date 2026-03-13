import axios from "axios";
import { attachResponseInterceptor } from "./interceptors/response.interceptor";

const client = axios.create({
  baseURL:
    (import.meta.env.VITE_API_BASE_URL as string) ||
    "http://localhost:8000/api",
  timeout: 15000,
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json"
  }
});

attachResponseInterceptor(client);

export default client;
