import axios from "axios";

// Ubah sesuai dengan alamat backend Anda
const API_URL = "http://10.10.99.87:8000";

export const getSensorStatus = async (sensorId) => {
  try {
    const response = await axios.get(
      `${API_URL}/api/sensor-status/${sensorId}`,
      {
        headers: {
          "Cache-Control": "no-cache",
          Pragma: "no-cache",
          Expires: "0",
        },
        params: {
          timestamp: new Date().getTime(),
        },
      }
    );
    console.log("Data yang diterima dari API:", response.data);
    return response.data;
  } catch (error) {
    console.error("Error fetching sensor status:", error);

    return {
      api: "Error",
      gas: "Error",
      suhu: "Error",
      wifi_status: "Error",
    };
  }
};
