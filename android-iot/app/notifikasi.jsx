import React, { useState } from 'react';
import { View, Text, TouchableOpacity } from 'react-native';
import { AntDesign } from '@expo/vector-icons'; 

const NotificationScreen = ({ message }) => {
  const [isMinimized, setIsMinimized] = useState(false);


  const renderMessages = () => {
    if (Array.isArray(message)) {
      return message.map((msg, index) => (
        <Text key={index} className="text-center text-white text-sm mb-2">
          {msg}
        </Text>
      ));
    }
 
    return <Text className="text-center text-white text-sm">{message}</Text>;
  };

  return (
    <View
      className={`${
        isMinimized ? 'justify-end' : 'justify-center'
      } bg-gray-800 p-4 mx-4 my-2 rounded-lg shadow-lg w-4/5 self-center`}
    >
      <View className="flex-row justify-between items-center">
        <Text className="text-base font-bold text-white">
          {isMinimized ? 'Notifikasi' : 'Detail Notifikasi'}
        </Text>
        <TouchableOpacity onPress={() => setIsMinimized(!isMinimized)}>
          <AntDesign
            name={isMinimized ? 'down' : 'up'}
            size={20}
            color="white"
          />
        </TouchableOpacity>
      </View>

 
      {!isMinimized && (
        <View className="mt-3">
          {renderMessages()}
        </View>
      )}
    </View>
  );
};

export default NotificationScreen;
