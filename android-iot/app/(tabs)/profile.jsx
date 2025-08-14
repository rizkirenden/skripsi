import React, { useEffect, useState } from 'react';
import { ScrollView, Text, View, Image } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { FontAwesome } from '@expo/vector-icons';
import { getProfile } from '../../api/profileApi'; 
import image from '../../constants/image'; 

const Profile = () => {
  const [profileData, setProfileData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null); 

  useEffect(() => {
    const fetchProfileData = async () => {
      try {
        const data = await getProfile();
        console.log('Profile Data:', data);  
        setProfileData(data);
        setError(null);
      } catch (error) {
        console.error('Error during profile fetch:', error.message);
        setError(error.message);
      } finally {
        setLoading(false);
      }
    };
  
    fetchProfileData();
  }, []);
  console.log(profileData)
  

  if (loading) {
    return (
      <SafeAreaView className="flex-1 justify-center items-center bg-[#191D3D]">
        <Text className="text-white text-lg">Loading...</Text>
      </SafeAreaView>
    );
  }

  if (error) {
    return (
      <SafeAreaView className="flex-1 justify-center items-center bg-[#191D3D]">
        <Text className="text-white text-lg">{error}</Text> 
      </SafeAreaView>
    );
  }

  if (!profileData) {
    return (
      <SafeAreaView className="flex-1 justify-center items-center bg-[#191D3D]">
        <Text className="text-white text-lg">Loading...</Text>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-[#191D3D]">
      <ScrollView contentContainerStyle={{ flexGrow: 1, paddingHorizontal: 16 }}>
        <View className="flex-1 justify-center items-center px-4">
          <Image
            source={image.Logo1} 
            className="absolute top-[-20px] left-[-20px] w-[120px] h-[120px] object-contain"
          />
        </View>
        <View className="py-5 bg-white mt-[100px] rounded-lg w-full">
          <Text className="text-xl font-bold text-black mb-5 text-center">Profile</Text>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="id-card" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">ID: {profileData.profile.id_pengguna}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="user" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Nama Depan: {profileData.profile.nama_depan}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="user" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Nama Belakang: {profileData.profile.nama_belakang}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="map-marker" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Tempat Lahir: {profileData.profile.tempat_lahir}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="calendar" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Tanggal Lahir: {profileData.profile.tanggal_lahir}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="home" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Alamat: {profileData.profile.alamat}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="map-pin" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Titik Koordinat Alamat: {profileData.profile.latitude},{profileData.profile.longitude}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="phone" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">No Telp: {profileData.profile.no_telp}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="user-circle" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">User Name: {profileData.profile.username}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="lock" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Password: {profileData.profile.password}</Text>
          </View>

          <View className="border-2 border-[#2A2D52] rounded-lg p-4 my-2 flex-row items-center">
            <FontAwesome name="envelope" size={24} color="white" />
            <Text className="ml-3 text-lg text-black">Email: {profileData.profile.email}</Text>
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
};

export default Profile;
