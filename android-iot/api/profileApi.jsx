import axios from "axios";
import AsyncStorage from "@react-native-async-storage/async-storage";

const API_URL = "http://10.10.99.87:8000"; // Sesuaikan URL backend API Anda

export const getProfile = async () => {
  try {
    const token = await AsyncStorage.getItem("userToken");
    console.log("Token from AsyncStorage:", token);

    if (!token) {
      throw new Error(
        "Token tidak tersedia. Anda harus login terlebih dahulu."
      );
    }

    const response = await axios.get(`${API_URL}/user/profile`, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    return response.data;
  } catch (error) {
    if (error.response) {
      console.error("Server Error:", error.response.data);
      throw new Error(error.response.data.message || "Gagal memuat profil");
    } else {
      console.error("Request Error:", error.message);
      throw new Error("Tidak dapat terhubung ke server. Coba lagi.");
    }
  }
};
