import { TouchableOpacity, Text } from 'react-native'
import React from 'react'

const CustomButton = ({ title, handlePress, containerStyles, textStyles, isLoading }) => {
  return (
    <TouchableOpacity
    onPress={handlePress}
    activieOpacity={0.7}
    className={`bg-cyan-400 rounded-xl min-h-[62px]  justify-center items-center w-52 ${containerStyles} ${isLoading ? 'opacity-50' : ''}`}
    disabled={isLoading}
    >
       <Text className={`text-black font-bold text-lg ${textStyles}`}> 
        {title}

       </Text>
    </TouchableOpacity>
  )
}

export default CustomButton