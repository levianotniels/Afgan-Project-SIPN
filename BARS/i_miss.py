import time
import sys

def print_animated(text, delay=0.05):
    """Menampilkan teks karakter demi karakter seperti efek mengetik"""
    for char in text:
        sys.stdout.write(char)
        sys.stdout.flush()
        time.sleep(delay)
    print()

def play_lyrics():
    # Daftar lirik lagu beserta jeda waktu (dalam detik) setelah baris selesai
    lyrics = [
        ("Merry Christmas, I miss you", 1.5),
        ("Wish that I was there with you", 1.5),
        ("Wrapped up in a blanket by the fire", 2.0),
        ("Counting down the days till I see you again", 2.0),
        ("Underneath the mistletoe", 1.5),
        ("Snow is falling soft and slow", 1.5),
        ("Merry Christmas, I miss you...", 2.5),
    ]

    print("=== Merry Christmas, I Miss You ===\n")
    time.sleep(1)

    for line, pause in lyrics:
        print_animated(line, delay=0.06)
        time.sleep(pause)

if __name__ == "__main__":
    play_lyrics()