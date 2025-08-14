import React, { useState } from 'react';
import { StyleSheet, TextInput, View, Image, Text, ImageBackground, Alert } from 'react-native';
import { useRouter } from 'expo-router'; 
import { loginUser } from '../../api/authApi'; 
import image from '../../constants/image'; 

const LoginScreen = () => {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [isLoading, setIsLoading] = useState(false); 
    const router = useRouter();

    const handleLogin = async () => {
        // Validasi input sederhana
        if (!email || !password) {
            return Alert.alert('Error', 'Email dan Password harus diisi.');
        }

        try {
            setIsLoading(true); 
            const data = await loginUser(email, password);
            Alert.alert('Login Berhasil', 'Selamat datang!');
            
      
            router.push('(tabs)/home');
        } catch (error) {
            console.error('Login Error:', error);
         
            const errorMessage = error.response?.data?.message || 'Terjadi kesalahan saat login. Coba lagi.';
            Alert.alert('Login Gagal', errorMessage);
        } finally {
            setIsLoading(false);
        }
    };

    return (
        <ImageBackground
            source={image.LoginImage}
            style={styles.background}
        >
       
            <Image
                source={image.Logo1}
                style={styles.logo}
            />

            <View style={styles.loginBox}>
                <TextInput
                    style={styles.inputField}
                    placeholder="Email"
                    placeholderTextColor="#888"
                    keyboardType="email-address" 
                    value={email}
                    onChangeText={setEmail}
                />
                <TextInput
                    style={styles.inputField}
                    placeholder="Password"
                    placeholderTextColor="#888"
                    secureTextEntry={true}
                    value={password}
                    onChangeText={setPassword}
                />

              
                <Text style={styles.loginButton} onPress={handleLogin} disabled={isLoading}>
                    <Text style={styles.buttonText}>
                        {isLoading ? 'Logging in...' : 'Login'}
                    </Text>
                </Text>
            </View>
        </ImageBackground>
    );
};

const styles = StyleSheet.create({
  background: {
      flex: 1,
      justifyContent: 'center',
      alignItems: 'center',
      width: '100%',
      height: '100%',
  },
  logo: {
      position: 'absolute',
      top: -20,
      left: -20,
      width: 120,
      height: 120,
      resizeMode: 'contain',
  },
  loginBox: {
      borderRadius: 20,
      padding: 30,
      width: 300,
      alignItems: 'center',
  },
  inputField: {
      marginVertical: 10,
      padding: 10,
      width: '100%',
      borderWidth: 1,
      borderColor: '#ddd',
      borderRadius: 5,
      fontSize: 16,
      backgroundColor: '#fff',
  },
  loginButton: {
      marginTop: 10,
      padding: 15,
      width: '100%',
      backgroundColor: '#f56a79',
      borderRadius: 5,
      alignItems: 'center',
  },
  buttonText: {
      color: '#fff',
      fontSize: 16,
      fontWeight: 'bold',
  },
});

export default LoginScreen;
