#include <iostream>
using namespace std;

// Funkcja wypisuje sformatowane działanie
void wypiszDzialanie(int liczba_1, int liczba_2, char operacja) {
    cout << liczba_1 << " " << operacja << " " << liczba_2 << " = " << endl;
}


int main()
{
    int liczba_1, liczba_2, wynik = 0;
    char operacja;

    cout << "Podaj pierwsza liczbe: ";
    cin >> liczba_1;
    cout << "Podaj druga liczbe: ";
    cin >> liczba_2;
    cout << "Podaj znak operacji: ";
    cin >> operacja;

    return 0;
}