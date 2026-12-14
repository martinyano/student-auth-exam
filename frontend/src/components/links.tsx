import {Link} from "expo-router";
import { View, StyleSheet } from "react-native";

export default function MyLink() {
    return(
        <View>
            <View style={styles.container}><Link href={"/"} style={styles.linkText}>Go to Sign In</Link></View>
            <View style={styles.container}><Link href={"/"} style={styles.linkText}>Go to Sign Up</Link></View>
        </View>
    );
}

const styles = StyleSheet.create({
  container: {
    padding: 10,
    borderRadius: 8,
    marginTop: 6,
    backgroundColor: "black",
  },
  linkText: {
    color: "white",
  }
});