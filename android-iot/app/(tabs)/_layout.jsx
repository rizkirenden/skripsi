import React from "react";
import { View, Text, Image, TouchableOpacity, Alert } from "react-native";
import { Tabs } from "expo-router";
import { icons } from "../../constants";
import { useNavigation } from "@react-navigation/native";
import { logoutUser } from "../../api/authApi";

const TabIcon = ({ icon, color, name, focused }) => {
  return (
    <View className="items-center justify-center gap-1">
      <Image
        source={icon}
        resizeMode="contain"
        style={{ width: 24, height: 24, tintColor: color }}
      />
      <Text
        className={`${focused ? "font-semibold" : "font-normal"} text-xs`}
        style={{ color: color }}
      >
        {name}
      </Text>
    </View>
  );
};

const Tabslayout = () => {
  const navigation = useNavigation();

  const handleLogout = async () => {
    try {
      await logoutUser();

      navigation.navigate("sign-in");
    } catch (error) {
      Alert.alert("Logout Gagal", error.message);
    }
  };

  return (
    <>
      <Tabs
        screenOptions={{
          tabBarShowLabel: false,
          tabBarActiveTintColor: "#3ABEF9",
          tabBarInactiveTintColor: "#000000",
          tabBarStyle: {
            backgroundColor: "#ffffff",
          },
        }}
      >
        <Tabs.Screen
          name="home"
          options={{
            title: "Home",
            headerShown: false,
            tabBarIcon: ({ color, focused }) => (
              <TouchableOpacity onPress={handleLogout}>
                <TabIcon
                  icon={icons.Logout}
                  color={color}
                  name="Log Out"
                  focused={focused}
                />
              </TouchableOpacity>
            ),
          }}
        />
        <Tabs.Screen
          name="profile"
          options={{
            title: "Profile",
            headerShown: false,
            tabBarIcon: ({ color, focused }) => (
              <TabIcon
                icon={icons.Account}
                color={color}
                name="Account"
                focused={focused}
              />
            ),
          }}
        />
      </Tabs>
    </>
  );
};

export default Tabslayout;
