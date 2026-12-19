import React, { useEffect, useRef, useState } from "react";
import {
  ActivityIndicator,
  BackHandler,
  Image,
  Linking,
  Platform,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from "react-native";
import { StatusBar } from "expo-status-bar";
import { SafeAreaProvider, SafeAreaView } from "react-native-safe-area-context";
import { WebView } from "react-native-webview";

const APP_URL = "https://matkasatta.online/login";

function MainApp() {
  const webViewRef = useRef(null);
  const [canGoBack, setCanGoBack] = useState(false);
  const [loading, setLoading] = useState(true);
  const [offline, setOffline] = useState(false);

  // Android hardware back button navigates inside WebView
  useEffect(() => {
    if (Platform.OS !== "android") return;
    const onBackPress = () => {
      if (canGoBack && webViewRef.current) {
        webViewRef.current.goBack();
        return true;
      }
      return false;
    };
    const sub = BackHandler.addEventListener("hardwareBackPress", onBackPress);
    return () => sub.remove();
  }, [canGoBack]);

  // Open WhatsApp, Telegram, UPI, tel links in native phone apps
  const handleShouldStartLoad = (request) => {
    const url = request.url || "";
    const isExternal =
      url.startsWith("whatsapp:") ||
      url.startsWith("tg:") ||
      url.startsWith("upi:") ||
      url.startsWith("tel:") ||
      url.startsWith("mailto:") ||
      url.includes("wa.me/") ||
      url.includes("api.whatsapp.com/") ||
      url.includes("t.me/");

    if (isExternal) {
      Linking.openURL(url).catch(() => {});
      return false;
    }
    return true;
  };

  return (
    <SafeAreaView style={styles.container} edges={["top", "bottom"]}>
      <StatusBar style="light" backgroundColor="#000000" />

      {offline ? (
        <View style={styles.offlineBox}>
          <Image source={require("./assets/icon.png")} style={styles.logo} />
          <Text style={styles.brand}>AGNI BABA</Text>
          <Text style={styles.offlineText}>
            Unable to connect. Please check your internet connection.
          </Text>
          <TouchableOpacity
            style={styles.retryBtn}
            onPress={() => {
              setOffline(false);
              setLoading(true);
              webViewRef.current?.reload();
            }}
          >
            <Text style={styles.retryBtnText}>RETRY</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <WebView
          ref={webViewRef}
          source={{ uri: APP_URL }}
          style={styles.webview}
          javaScriptEnabled
          domStorageEnabled
          allowFileAccess
          allowUniversalAccessFromFileURLs
          mixedContentMode="compatibility"
          pullToRefreshEnabled
          setSupportMultipleWindows={false}
          onNavigationStateChange={(nav) => setCanGoBack(nav.canGoBack)}
          onShouldStartLoadWithRequest={handleShouldStartLoad}
          onLoadEnd={() => setLoading(false)}
          onError={() => {
            setLoading(false);
            setOffline(true);
          }}
        />
      )}

      {loading && !offline && (
        <View style={styles.loaderOverlay}>
          <Image source={require("./assets/icon.png")} style={styles.logo} />
          <Text style={styles.brand}>AGNI BABA</Text>
          <ActivityIndicator size="large" color="#ffc107" style={{ marginTop: 18 }} />
        </View>
      )}
    </SafeAreaView>
  );
}

export default function App() {
  return (
    <SafeAreaProvider>
      <MainApp />
    </SafeAreaProvider>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: "#000000",
  },
  webview: {
    flex: 1,
    backgroundColor: "#000000",
  },
  loaderOverlay: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: "#000000",
    alignItems: "center",
    justifyContent: "center",
  },
  offlineBox: {
    flex: 1,
    backgroundColor: "#000000",
    alignItems: "center",
    justifyContent: "center",
    padding: 24,
  },
  logo: {
    width: 110,
    height: 110,
    borderRadius: 55,
    borderWidth: 2,
    borderColor: "#ffc107",
    marginBottom: 14,
  },
  brand: {
    color: "#ffc107",
    fontSize: 24,
    fontWeight: "800",
    letterSpacing: 1.5,
  },
  offlineText: {
    color: "#adb5bd",
    fontSize: 14,
    textAlign: "center",
    marginTop: 10,
    marginBottom: 22,
  },
  retryBtn: {
    backgroundColor: "#ffc107",
    paddingHorizontal: 32,
    paddingVertical: 12,
    borderRadius: 8,
  },
  retryBtnText: {
    color: "#000000",
    fontWeight: "800",
    fontSize: 14,
  },
});
