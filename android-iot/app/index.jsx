import { StatusBar } from 'expo-status-bar';
import { ScrollView, Text, View, Image, ActivityIndicator, Animated, Easing } from 'react-native';
import { useRouter } from 'expo-router';
import { styled } from 'nativewind';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useState, useEffect, useRef } from 'react';

import image from '../constants/image';

export default function App() {
  const router = useRouter(); 
  const [isLoading, setIsLoading] = useState(true);
  const spinValue = useRef(new Animated.Value(0)).current;

  useEffect(() => {
  
    setTimeout(() => {
      router.push('./(auth)/sign-in');
      setIsLoading(false);
    }, 3000);

  
    Animated.loop(
      Animated.timing(spinValue, {
        toValue: 1,
        duration: 5000,
        easing: Easing.linear,
        useNativeDriver: true,
      })
    ).start();
  }, []);

  const spin = spinValue.interpolate({
    inputRange: [0, 1],
    outputRange: ['0deg', '360deg']
  });

  if (isLoading) {
    return (
      <SafeAreaView className="bg-white h-full justify-center items-center">
        <Image 
          source={image.Splash1} 
          className="w-full h-[90%]" 
          resizeMode="cover" 
        />
        <Animated.View style={{ transform: [{ rotate: spin }] }}>
  
        </Animated.View>
        <View className="absolute bottom-12">
          <ActivityIndicator size="large" color="#0000ff" />
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView className="bg-white h-full">
      <ScrollView contentContainerStyle={{ flex: 1 }}>
        <View className="flex-1 w-full justify-center items-center min-h-[85vh] px-4">
          <Image 
            source={image.Splash} 
            className="w-full h-[90%]"
            resizeMode="cover" 
          />
          <View className="absolute justify-center items-center">
            <Image 
              source={image.Logo} 
              className="w-48 h-48 mt-5" 
            />
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}