import axios from "axios";
import AsyncStorage from "@react-native-async-storage/async-storage";

const API_URL = "http://10.10.99.87:8000"; // Ubah ini sesuai dengan URL backend API Anda

export const loginUser = async (email, password) => {
  try {
    const response = await axios.post(`${API_URL}/user/login`, {
      email: email,
      password: password,
    });

    const token = response.data.access_token;

    if (token) {
      console.log("Token diterima:", token);

      await AsyncStorage.setItem("userToken", token);
    } else {
      console.error("Token tidak ditemukan dalam respons API.");
      throw new Error("Token tidak valid.");
    }

    return response.data;
  } catch (error) {
    if (error.response) {
      console.error("Server Error:", error.response.data);
      throw new Error(error.response.data.message || "Login gagal");
    } else {
      console.error("Request Error:", error.message);
      throw new Error("Tidak dapat terhubung ke server. Coba lagi.");
    }
  }
};

export const logoutUser = async () => {
  try {
    const token = await AsyncStorage.getItem("userToken");

    if (!token) {
      throw new Error(
        "Token tidak tersedia. Anda harus login terlebih dahulu."
      );
    }

    const response = await axios.post(
      `${API_URL}/user/logout`,
      {},
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    );

    await AsyncStorage.removeItem("userToken");

    return response.data;
  } catch (error) {
    if (error.response) {
      console.error("Server Error:", error.response.data);
      throw new Error(error.response.data.message || "Logout gagal");
    } else {
      console.error("Request Error:", error.message);
      throw new Error("Tidak dapat terhubung ke server. Coba lagi.");
    }
  }
};
