import React, { useEffect, useState } from "react";
import { SafeAreaView, ScrollView, View, Image, Text } from "react-native";
import image from "../../constants/image";
import NotificationScreen from "../notifikasi";
import { getSensorStatus } from "../../api/sensorApi";
import { getProfile } from "../../api/profileApi";

const Home = () => {
  const [status, setStatus] = useState({
    temperature: "",
    gas: "",
    flame: "",
    wifi_status: "",
  });
  const [notificationMessages, setNotificationMessages] = useState([]);
  const [profileData, setProfileData] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(true);

  const fetchStatus = async (sensorId) => {
    try {
      const apiStatus = await getSensorStatus(sensorId);
      console.log("Status yang diterima dari API:", apiStatus);

      setStatus((prevStatus) => {
        if (
          apiStatus.temperature !== prevStatus.temperature ||
          apiStatus.gas !== prevStatus.gas ||
          apiStatus.flame !== prevStatus.flame ||
          apiStatus.wifi_status !== prevStatus.wifi_status
        ) {
          console.log(
            "Perubahan terdeteksi pada status, memperbarui tampilan..."
          );
          return apiStatus;
        }
        console.log("Tidak ada perubahan pada status");
        return prevStatus;
      });

      const newMessages = [];
      if (apiStatus.gas === "Ada Gas") {
        newMessages.push("Peringatan! Gas terdeteksi! Harap berhati-hati.");
      }
      if (apiStatus.flame === "Ada Api") {
        newMessages.push(
          "Peringatan! Kebakaran terdeteksi! Harap berhati-hati."
        );
      }
      if (parseFloat(apiStatus.temperature.replace("°C", "")) > 50) {
        newMessages.push(
          "Peringatan! Suhu tinggi terdeteksi! Harap berhati-hati."
        );
      }
      setNotificationMessages(newMessages);
    } catch (error) {
      console.error("Error fetching sensor status:", error);
      setStatus((prevStatus) => ({
        ...prevStatus,
        temperature: "Error",
        gas: "Error",
        flame: "Error",
        wifi_status: "offline",
      }));
      setNotificationMessages(["Error: Unable to fetch sensor data."]);
    }
  };

  useEffect(() => {
    const fetchProfileData = async () => {
      try {
        const data = await getProfile();
        console.log("Data Profil:", data);
        setProfileData(data);
        setError(null);
      } catch (error) {
        console.error("Error during profile fetch:", error.message);
        setError(error.message);
      } finally {
        setLoading(false);
      }
    };

    fetchProfileData();
  }, []);

  useEffect(() => {
    if (profileData && profileData.profile && profileData.profile.id_sensor) {
      const sensorId = profileData.profile.id_sensor;
      fetchStatus(sensorId);
      const intervalId = setInterval(() => fetchStatus(sensorId), 5000);

      return () => clearInterval(intervalId);
    }
  }, [profileData]);

  console.log(profileData);

  return (
    <SafeAreaView className="bg-[#191D3D] h-full">
      <ScrollView contentContainerStyle={{ flexGrow: 1 }}>
        <View className="flex flex-1 w-full justify-center items-center min-h-[85vh] px-4">
          <Image
            source={image.Logo1}
            className="absolute top-[-5] left-[-5] w-[120px] h-[120px] object-contain"
          />
          <Text className="text-white mt-2 text-lg font-bold">Status</Text>

          {/* Kartu Deteksi Api */}
          <View className="bg-[#2A2D52] rounded-lg p-4 my-2 items-center w-[80%] shadow-lg">
            <Text className="text-white mt-2 text-lg font-bold">Api</Text>
            <Image source={image.Api} className="w-[50px] h-[50px]" />
            <Text className="text-white mt-2 text-lg font-bold">
              {status.flame}
            </Text>
          </View>

          {/* Kartu Deteksi Gas */}
          <View className="bg-[#2A2D52] rounded-lg p-4 my-2 items-center w-[80%] shadow-lg">
            <Text className="text-white mt-2 text-lg font-bold">Gas</Text>
            <Image source={image.Gas} className="w-[50px] h-[50px]" />
            <Text className="text-white mt-2 text-lg font-bold">
              {status.gas}
            </Text>
          </View>

          {/* Kartu Suhu */}
          <View className="bg-[#2A2D52] rounded-lg p-4 my-2 items-center w-[80%] shadow-lg">
            <Text className="text-white mt-2 text-lg font-bold">Suhu</Text>
            <Image source={image.Termometer} className="w-[50px] h-[50px]" />
            <Text className="text-white mt-2 text-lg font-bold">
              {status.temperature}
            </Text>
          </View>
        </View>

        {notificationMessages.length > 0 && (
          <View className="absolute top-5 left-0 right-0 px-4 items-center z-50">
            <NotificationScreen message={notificationMessages} />
          </View>
        )}
      </ScrollView>
    </SafeAreaView>
  );
};

export default Home;
